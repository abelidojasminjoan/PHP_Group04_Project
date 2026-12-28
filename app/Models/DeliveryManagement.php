<?php
declare(strict_types=1);

final class DeliveryManagement
{
    public const STATUSES = ['assigned'=>'Assigned','out_for_delivery'=>'Out for delivery','delivered'=>'Delivered','failed'=>'Delivery attempted','cancelled'=>'Cancelled'];

    public static function actor(mysqli $conn, int $id, array $roles, bool $lock = false): array
    {
        $s=$conn->prepare('SELECT id,role_id,first_name,last_name,status,failed_login_attempts,locked_until FROM users WHERE id=?'.($lock?' FOR UPDATE':''));
        $s->bind_param('i',$id);$s->execute();$user=$s->get_result()->fetch_assoc();$s->close();
        if (!$user || !in_array((int)$user['role_id'],$roles,true) || $user['status']!=='active' || isPureViaLoginLocked($conn,$user,securityPolicy($conn))) {
            throw new DomainException('You do not have access to this delivery task.');
        }
        return $user;
    }

    public static function riders(mysqli $conn): array
    {
        $s=$conn->prepare("SELECT id,TRIM(CONCAT_WS(' ',first_name,last_name)) AS name FROM users
            WHERE role_id=4 AND status='active' AND locked_until IS NULL AND failed_login_attempts<? ORDER BY first_name,last_name,id");
        $max=securityPolicy($conn)['max_login_attempts'];$s->bind_param('i',$max);$s->execute();
        return $s->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public static function assignment(mysqli $conn, int $orderId): ?array
    {
        $s=$conn->prepare('SELECT d.*,TRIM(CONCAT_WS(\' \',u.first_name,u.last_name)) AS rider_name FROM order_deliveries d JOIN users u ON u.id=d.rider_id WHERE d.order_id=?');
        $s->bind_param('i',$orderId);$s->execute();return $s->get_result()->fetch_assoc();
    }

    public static function dispatchRows(mysqli $conn, int $actorId): array
    {
        self::actor($conn,$actorId,[1,2]);
        return $conn->query("SELECT o.id AS order_id,o.order_number,TRIM(CONCAT_WS(' ',o.first_name,o.last_name)) AS recipient,
            o.city,o.province,o.order_status,o.payment_status,d.rider_id,d.note,d.assigned_at,
            TRIM(CONCAT_WS(' ',u.first_name,u.last_name)) AS rider_name,
            CASE WHEN o.order_status='cancelled' THEN 'cancelled' WHEN o.order_status IN ('delivered','completed') THEN 'delivered' ELSE COALESCE(d.status,'unassigned') END AS status
            FROM orders o LEFT JOIN order_deliveries d ON d.order_id=o.id LEFT JOIN users u ON u.id=d.rider_id
            WHERE d.order_id IS NOT NULL OR (o.order_status IN ('preparing','shipping') AND
                (o.payment_status='paid' OR (o.payment_status='pending' AND
                (SELECT p.payment_method FROM payments p WHERE p.order_id=o.id ORDER BY p.id DESC LIMIT 1)='cod')))
            ORDER BY o.created_at DESC,o.id DESC")->fetch_all(MYSQLI_ASSOC);
    }

    public static function dispatchDetails(mysqli $conn, int $actorId, int $id): array
    {
        self::actor($conn,$actorId,[1,2]);
        $order=self::order($conn,$id);
        if (!$order) throw new OutOfBoundsException('Order not found.');
        $assignment=self::assignment($conn,$id);
        if (!$assignment && !in_array($order['order_status'],['preparing','shipping'],true)) throw new DomainException('This order is not ready for dispatch.');
        $revision=hash('sha256',json_encode([$order,$assignment],JSON_THROW_ON_ERROR));
        return ['id'=>$id,'number'=>$order['order_number'],'recipient'=>trim($order['first_name'].' '.$order['last_name']),
            'phone'=>$order['phone'],'address'=>array_values(array_filter([$order['address_line1'],$order['address_line2'],implode(', ',array_filter([$order['barangay'],$order['city'],$order['province']])),$order['postal_code'],$order['country']])),
            'rider_id'=>(int)($assignment['rider_id']??0),'rider_name'=>$assignment['rider_name']??'',
            'status'=>$order['order_status']==='cancelled'?'cancelled':(in_array($order['order_status'],['delivered','completed'],true)?'delivered':($assignment['status']??'unassigned')),
            'note'=>$assignment['note']??'','revision'=>$revision,
            'can_assign'=>in_array($order['order_status'],['preparing','shipping'],true)&&!in_array($assignment['status']??'', ['out_for_delivery','delivered'],true)];
    }

    public static function assign(mysqli $conn, int $actorId, int $id, array $data): array
    {
        $rider=filter_var($data['rider_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]);
        $revision=$data['revision']??null;
        if ($rider===false || $rider===null || !is_string($revision)) throw new InvalidArgumentException('Choose a rider and reopen the order if its details changed.');
        $conn->begin_transaction();
        try {
            if (!self::order($conn,$id,true)) throw new OutOfBoundsException('Order not found.');
            self::actor($conn,$actorId,[1,2],true);
            $old=self::dispatchDetails($conn,$actorId,$id);
            if (!hash_equals($old['revision'],$revision)) throw new DomainException('This order changed. Close and reopen it before assigning a rider.');
            self::assignLocked($conn,$actorId,$id,$rider);
            $result=self::dispatchDetails($conn,$actorId,$id);$conn->commit();return $result;
        } catch (Throwable $error) { $conn->rollback();throw $error; }
    }

    /** The caller holds the order lock and commits the assignment together with order changes. */
    public static function assignLocked(mysqli $conn, int $actorId, int $orderId, int $riderId): void
    {
        self::actor($conn,$actorId,[1,2],true);
        $current=self::assignment($conn,$orderId);
        if ((int)($current['rider_id']??0)===$riderId) return;
        $order=self::order($conn,$orderId);
        if (!$order) throw new OutOfBoundsException('Order not found.');
        if (!in_array($order['order_status'],['preparing','shipping'],true)) throw new DomainException('Assign a rider after the order is Processing or Shipped.');
        if ($current && in_array($current['status'],['out_for_delivery','delivered'],true)) throw new DomainException('A delivery already in progress or completed cannot be reassigned.');
        if ($riderId>0) {
            self::actor($conn,$riderId,[4],true);
            self::eligible($order);
            $s=$conn->prepare("INSERT INTO order_deliveries(order_id,rider_id,assigned_by) VALUES(?,?,?)
                ON DUPLICATE KEY UPDATE rider_id=VALUES(rider_id),assigned_by=VALUES(assigned_by),status='assigned',
                note='',revision=revision+1,assigned_at=NOW(),started_at=NULL,delivered_at=NULL");
            $s->bind_param('iii',$orderId,$riderId,$actorId);$s->execute();
        } else {
            $s=$conn->prepare('DELETE FROM order_deliveries WHERE order_id=?');$s->bind_param('i',$orderId);$s->execute();
        }
        self::audit($conn,$actorId,$orderId,$riderId?'Assigned order to rider #'.$riderId.'.':'Removed delivery assignment.');
    }

    private static function order(mysqli $conn, int $id, bool $lock = false): ?array
    {
        $s=$conn->prepare("SELECT o.*, (SELECT p.payment_method FROM payments p WHERE p.order_id=o.id ORDER BY p.id DESC LIMIT 1) AS payment_method
            FROM orders o WHERE o.id=?".($lock?' FOR UPDATE':''));
        $s->bind_param('i',$id);$s->execute();return $s->get_result()->fetch_assoc();
    }

    private static function eligible(array $order): void
    {
        if (!in_array($order['order_status'],['preparing','shipping'],true)) throw new DomainException('This order is no longer available for delivery.');
        if ($order['payment_status']!=='paid' && !($order['payment_method']==='cod' && $order['payment_status']==='pending')) {
            throw new DomainException('Only paid orders or pending Cash on Delivery orders can be dispatched.');
        }
    }

    private static function revision(array $assignment, array $order): string
    {
        return hash('sha256',json_encode([$assignment['rider_id'],$assignment['revision'],$assignment['assigned_at'],$order['order_status'],$order['payment_status'],$order['updated_at']],JSON_THROW_ON_ERROR));
    }

    public static function rows(mysqli $conn, int $actorId, bool $team = false): array
    {
        self::actor($conn,$actorId,$team?[1,2]:[4]);
        $where=$team?'1=1':'d.rider_id=?';
        $s=$conn->prepare("SELECT d.order_id,d.rider_id,d.assigned_at,d.delivered_at,d.note,
            CASE WHEN o.order_status='cancelled' THEN 'cancelled' WHEN o.order_status IN ('delivered','completed') THEN 'delivered' ELSE d.status END AS status,
            o.order_number,TRIM(CONCAT_WS(' ',o.first_name,o.last_name)) AS recipient,o.city,o.province,
            TRIM(CONCAT_WS(' ',u.first_name,u.last_name)) AS rider_name
            FROM order_deliveries d JOIN orders o ON o.id=d.order_id JOIN users u ON u.id=d.rider_id WHERE $where ORDER BY d.assigned_at DESC,d.order_id DESC");
        if (!$team) $s->bind_param('i',$actorId);
        $s->execute();return $s->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public static function details(mysqli $conn, int $actorId, int $orderId, bool $team = false): array
    {
        self::actor($conn,$actorId,$team?[1,2]:[4]);
        $assignment=self::assignment($conn,$orderId);
        if (!$assignment || (!$team && (int)$assignment['rider_id']!==$actorId)) throw new OutOfBoundsException('Delivery not found.');
        $order=self::order($conn,$orderId);
        $s=$conn->prepare('SELECT product_name,quantity FROM order_items WHERE order_id=? ORDER BY id');$s->bind_param('i',$orderId);$s->execute();
        $status=$order['order_status']==='cancelled'?'cancelled':(in_array($order['order_status'],['delivered','completed'],true)?'delivered':$assignment['status']);
        return ['id'=>$orderId,'number'=>$order['order_number'],'recipient'=>trim($order['first_name'].' '.$order['last_name']),
            'phone'=>$order['phone'],'address'=>array_values(array_filter([$order['address_line1'],$order['address_line2'],
                implode(', ',array_filter([$order['barangay'],$order['city'],$order['province']])),trim($order['postal_code'].' '.$order['country'])])),
            'items'=>$s->get_result()->fetch_all(MYSQLI_ASSOC),'status'=>$status,'note'=>$assignment['note'],
            'rider_name'=>$assignment['rider_name'],'revision'=>self::revision($assignment,$order),
            'cash_due'=>$order['payment_method']==='cod' && $order['payment_status']==='pending'?(float)$order['total_amount']:0,
            'payment_label'=>$order['payment_status']==='paid'?'Paid':($order['payment_method']==='cod'?'Cash on Delivery':'Awaiting payment'),
            'can_update'=>!$team && in_array($status,['assigned','out_for_delivery','failed'],true) && in_array($order['order_status'],['preparing','shipping'],true)
                && ($order['payment_status']==='paid'||($order['payment_method']==='cod'&&$order['payment_status']==='pending'))];
    }

    public static function update(mysqli $conn, int $riderId, int $id, array $data): array
    {
        $status=$data['status']??null;$revision=$data['revision']??null;$note=$data['note']??'';
        if (!in_array($status,['out_for_delivery','delivered','failed'],true) || !is_string($revision) || !preg_match('/^[a-f0-9]{64}$/D',$revision)) throw new InvalidArgumentException('Choose a valid delivery update.');
        if (!is_string($note) || mb_strlen($note)>1000 || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u',$note)) throw new InvalidArgumentException('Delivery notes must be no more than 1,000 characters.');
        $note=trim($note);
        if ($status==='failed' && mb_strlen($note)<5) throw new InvalidArgumentException('Describe why the delivery could not be completed (at least 5 characters).');
        if ($status==='delivered' && ($data['confirm_delivered']??false)!==true) throw new InvalidArgumentException('Confirm the parcel was handed to the recipient before marking it delivered.');
        $conn->begin_transaction();
        try {
            $order=self::order($conn,$id,true);
            if (!$order) throw new OutOfBoundsException('Delivery not found.');
            self::actor($conn,$riderId,[4],true);
            $assignment=self::assignment($conn,$id);
            if (!$assignment || (int)$assignment['rider_id']!==$riderId) throw new OutOfBoundsException('Delivery not found.');
            if (!hash_equals(self::revision($assignment,$order),$revision)) throw new DomainException('This delivery changed. Close and reopen it before updating.');
            self::eligible($order);
            $allowed=['assigned'=>['out_for_delivery'],'out_for_delivery'=>['delivered','failed'],'failed'=>['out_for_delivery']];
            if (!in_array($status,$allowed[$assignment['status']]??[],true)) throw new DomainException('This delivery status cannot be changed in that order.');
            $s=$conn->prepare("UPDATE order_deliveries SET status=?,note=?,revision=revision+1,
                started_at=CASE WHEN ?='out_for_delivery' THEN COALESCE(started_at,NOW()) ELSE started_at END,
                delivered_at=CASE WHEN ?='delivered' THEN NOW() ELSE delivered_at END WHERE order_id=? AND rider_id=?");
            $s->bind_param('ssssii',$status,$note,$status,$status,$id,$riderId);$s->execute();
            $next=$status==='delivered'?'delivered':'shipping';
            $s=$conn->prepare('UPDATE orders SET order_status=? WHERE id=?');$s->bind_param('si',$next,$id);$s->execute();
            self::audit($conn,$riderId,$id,'Delivery '.$assignment['status'].' to '.$status.($note!==''?'. Note: '.$note:''));
            $result=self::details($conn,$riderId,$id);$conn->commit();
        } catch (Throwable $error) { $conn->rollback();throw $error; }
        if ($next!==$order['order_status']) {
            try { OrderStatusEmail::send($conn,$id,(int)$order['user_id'],$order['order_status'],$next,$order['payment_status'],$order['payment_status']); }
            catch (Throwable $error) { error_log('Delivery update email failed for order '.$id.'.'); }
        }
        return $result;
    }

    private static function audit(mysqli $conn, int $actorId, int $orderId, string $description): void
    {
        $ip=filter_var($_SERVER['REMOTE_ADDR']??'',FILTER_VALIDATE_IP)?:null;
        $s=$conn->prepare("INSERT INTO audit_logs(user_id,action,module,record_id,description,ip_address) VALUES(?,'DELIVERY_UPDATE','deliveries',?,?,?)");
        $record=(string)$orderId;$s->bind_param('isss',$actorId,$record,$description,$ip);$s->execute();
    }
}
