<?php
declare(strict_types=1);
/** SQL access for the Order feature. Controllers bind request values; SQL remains here. */
final class OrderQueries
{
    /** Database operation used by public/cart.php. */
    public static function prepareProductImages(mysqli $connection)
    {
        return $connection->prepare("
            SELECT
                ci.id,
                ci.quantity,
                ci.product_variant_id,
                p.id AS product_id,
                p.product_name,
                p.image,
                p.status AS product_status,
                c.category_name,
                c.status AS category_status,
                pv.size_capacity,
                pv.price,
                pv.stock_quantity,
                (
                    SELECT pi.image_path
                    FROM product_images pi
                    WHERE pi.product_id = p.id
                    ORDER BY pi.sort_order ASC, pi.id ASC
                    LIMIT 1
                ) AS primary_image
            FROM cart_items ci
            INNER JOIN carts ca ON ca.id = ci.cart_id
            INNER JOIN product_variants pv
                ON pv.id = ci.product_variant_id
            INNER JOIN products p ON p.id = pv.product_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE ca.user_id = ?
            ORDER BY ci.id DESC
        ");
    }

    /** Database operation used by public/cart.php. */
    public static function prepareProductVariants(mysqli $connection, $placeholders)
    {
        return $connection->prepare("
                SELECT
                    id,
                    product_id,
                    size_capacity,
                    price,
                    stock_quantity
                FROM product_variants
                WHERE product_id IN ($placeholders)
                ORDER BY id ASC
            ");
    }

    /** Database operation used by public/checkout.php. */
    public static function prepareUsers(mysqli $connection)
    {
        return $connection->prepare("
        SELECT CONCAT_WS(' ', first_name, last_name) AS name, phone
        FROM users
        WHERE id = ?
        LIMIT 1
    ");
    }

    /** Database operation used by public/checkout.php. */
    public static function prepareUserAddresses(mysqli $connection)
    {
        return $connection->prepare("
        SELECT * FROM user_addresses
        WHERE user_id = ?
        ORDER BY is_default DESC, created_at ASC, id ASC
        LIMIT 1
    ");
    }

    /** Database operation used by public/checkout.php. */
    public static function prepareProductImages2(mysqli $connection, $placeholders)
    {
        return $connection->prepare("
        SELECT
            ci.id,
            ci.quantity,
            ci.product_variant_id,
            p.id AS product_id,
            p.product_name,
            p.image,
            pv.size_capacity,
            pv.variant_label,
            pv.price,
            pv.stock_quantity,
            (
                SELECT pi.image_path
                FROM product_images pi
                WHERE pi.product_id = p.id
                ORDER BY pi.sort_order ASC, pi.id ASC
                LIMIT 1
            ) AS primary_image
        FROM cart_items ci
        INNER JOIN carts ca ON ca.id = ci.cart_id
        INNER JOIN product_variants pv
            ON pv.id = ci.product_variant_id
        INNER JOIN products p ON p.id = pv.product_id
        INNER JOIN categories c ON c.id = p.category_id
        WHERE ca.user_id = ?
          AND ci.id IN ($placeholders)
          AND p.status = 'active'
          AND c.status = 'active'
          AND pv.stock_quantity >= ci.quantity
        ORDER BY ci.id DESC
    ");
    }

    /** Database operation used by public/my-orders.php. */
    public static function preparePayments(mysqli $connection)
    {
        return $connection->prepare("
    SELECT
        o.*,
        (
            SELECT p.payment_method
            FROM payments p
            WHERE p.order_id = o.id
            ORDER BY p.id DESC
            LIMIT 1
        ) AS payment_method
    FROM orders o
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC, o.id DESC
");
    }

    /** Database operation used by public/my-orders.php. */
    public static function prepareProductImages3(mysqli $connection, $placeholders)
    {
        return $connection->prepare("
        SELECT
            oi.id,
            oi.order_id,
            oi.product_id,
            oi.product_name,
            oi.quantity,
            oi.unit_price,
            oi.subtotal,
            p.image,
            (
                SELECT pi.image_path
                FROM product_images pi
                WHERE pi.product_id = oi.product_id
                ORDER BY pi.sort_order ASC, pi.id ASC
                LIMIT 1
            ) AS gallery_image
        FROM order_items oi
        LEFT JOIN products p
            ON p.id = oi.product_id
        WHERE oi.order_id IN ($placeholders)
        ORDER BY oi.id ASC
    ");
    }

    /** Database operation used by public/my-orders.php. */
    public static function prepareProductReviews(mysqli $connection)
    {
        return $connection->prepare('SELECT product_id FROM product_reviews WHERE user_id = ?');
    }

    /** Database operation used by admin/orders/orders.php. */
    public static function queryStatement(mysqli $connection, $sql)
    {
        return $connection->query($sql);
    }

    /** Database operation used by admin/payments/payments.php. */
    public static function queryStatement2(mysqli $connection, $sql)
    {
        return $connection->query($sql);
    }

    /** Database operation used by staff/orders/orders.php. */
    public static function queryStatement3(mysqli $connection, $sql)
    {
        return $connection->query($sql);
    }

    /** Database operation used by staff/payments/payments.php. */
    public static function queryStatement4(mysqli $connection, $sql)
    {
        return $connection->query($sql);
    }

    /** Database operation used by actions/admin/orders/order.php. */
    public static function prepareUsers2(mysqli $connection)
    {
        return $connection->prepare('SELECT role_id,status,failed_login_attempts,locked_until FROM users WHERE id=?');
    }

    /** Database operation used by actions/admin/returns/evidence.php. */
    public static function prepareOrderReturnRequests(mysqli $connection)
    {
        return $connection->prepare('SELECT evidence_json FROM order_return_requests WHERE id=?');
    }

    /** Database operation used by actions/cart/add.php. */
    public static function prepareProductVariants2(mysqli $connection)
    {
        return $connection->prepare("
        SELECT
            pv.id,
            pv.product_id,
            pv.size_capacity,
            pv.stock_quantity,
            p.product_name
        FROM product_variants pv
        INNER JOIN products p
            ON p.id = pv.product_id
        INNER JOIN categories c
            ON c.id = p.category_id
        WHERE pv.id = ?
          AND pv.product_id = ?
          AND p.status = 'active'
          AND c.status = 'active'
        LIMIT 1
        FOR UPDATE
    ");
    }

    /** Database operation used by actions/cart/add.php. */
    public static function prepareCarts(mysqli $connection)
    {
        return $connection->prepare("
        SELECT id
        FROM carts
        WHERE user_id = ?
        LIMIT 1
        FOR UPDATE
    ");
    }

    /** Database operation used by actions/cart/add.php. */
    public static function prepareCarts2(mysqli $connection)
    {
        return $connection->prepare("
            INSERT INTO carts (user_id)
            VALUES (?)
        ");
    }

    /** Database operation used by actions/cart/add.php. */
    public static function prepareCartItems(mysqli $connection)
    {
        return $connection->prepare("
        SELECT id, quantity
        FROM cart_items
        WHERE cart_id = ?
          AND product_variant_id = ?
        LIMIT 1
        FOR UPDATE
    ");
    }

    /** Database operation used by actions/cart/add.php. */
    public static function prepareCartItems2(mysqli $connection)
    {
        return $connection->prepare("
            UPDATE cart_items
            SET quantity = ?
            WHERE id = ?
              AND cart_id = ?
        ");
    }

    /** Database operation used by actions/cart/add.php. */
    public static function prepareCartItems3(mysqli $connection)
    {
        return $connection->prepare("
            INSERT INTO cart_items (
                cart_id,
                product_variant_id,
                quantity
            )
            VALUES (?, ?, ?)
        ");
    }

    /** Database operation used by actions/cart/add.php. */
    public static function prepareCartItems4(mysqli $connection)
    {
        return $connection->prepare("
        SELECT COALESCE(SUM(quantity), 0) AS total
        FROM cart_items
        WHERE cart_id = ?
    ");
    }

    /** Database operation used by actions/cart/update.php. */
    public static function prepareCartItems5(mysqli $connection, $placeholders)
    {
        return $connection->prepare("
            DELETE ci
            FROM cart_items ci
            INNER JOIN carts ca ON ca.id = ci.cart_id
            WHERE ca.user_id = ?
              AND ci.id IN ($placeholders)
        ");
    }

    /** Database operation used by actions/cart/update.php. */
    public static function prepareCartItems6(mysqli $connection)
    {
        return $connection->prepare("
        SELECT
            ci.id,
            ci.quantity,
            ci.product_variant_id,
            pv.product_id
        FROM cart_items ci
        INNER JOIN carts ca ON ca.id = ci.cart_id
        INNER JOIN product_variants pv
            ON pv.id = ci.product_variant_id
        WHERE ci.id = ?
          AND ca.user_id = ?
        LIMIT 1
    ");
    }

    /** Database operation used by actions/cart/update.php. */
    public static function prepareCartItems7(mysqli $connection)
    {
        return $connection->prepare("
            DELETE FROM cart_items WHERE id = ?
        ");
    }

    /** Database operation used by actions/cart/update.php. */
    public static function prepareProductVariants3(mysqli $connection)
    {
        return $connection->prepare("
            SELECT pv.stock_quantity
            FROM product_variants pv
            INNER JOIN products p ON p.id = pv.product_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE pv.id = ?
              AND p.status = 'active'
              AND c.status = 'active'
            LIMIT 1
        ");
    }

    /** Database operation used by actions/cart/update.php. */
    public static function prepareCartItems8(mysqli $connection)
    {
        return $connection->prepare("
            UPDATE cart_items
            SET quantity = ?
            WHERE id = ?
        ");
    }

    /** Database operation used by actions/cart/update.php. */
    public static function prepareProductVariants4(mysqli $connection)
    {
        return $connection->prepare("
            SELECT pv.id, pv.stock_quantity
            FROM product_variants pv
            INNER JOIN products p ON p.id = pv.product_id
            INNER JOIN categories c ON c.id = p.category_id
            WHERE pv.id = ?
              AND pv.product_id = ?
              AND p.status = 'active'
              AND c.status = 'active'
            LIMIT 1
        ");
    }

    /** Database operation used by actions/cart/update.php. */
    public static function prepareCartItems9(mysqli $connection)
    {
        return $connection->prepare("
                SELECT ci.id, ci.quantity
                FROM cart_items ci
                INNER JOIN carts ca ON ca.id = ci.cart_id
                WHERE ca.user_id = ?
                  AND ci.product_variant_id = ?
                  AND ci.id <> ?
                LIMIT 1
                FOR UPDATE
            ");
    }

    /** Database operation used by actions/cart/update.php. */
    public static function prepareCartItems10(mysqli $connection)
    {
        return $connection->prepare("
                    UPDATE cart_items
                    SET quantity = ?
                    WHERE id = ?
                ");
    }

    /** Database operation used by actions/cart/update.php. */
    public static function prepareCartItems11(mysqli $connection)
    {
        return $connection->prepare("
                    DELETE FROM cart_items WHERE id = ?
                ");
    }

    /** Database operation used by actions/cart/update.php. */
    public static function prepareCartItems12(mysqli $connection)
    {
        return $connection->prepare("
                    UPDATE cart_items
                    SET product_variant_id = ?, quantity = ?
                    WHERE id = ?
                ");
    }

    /** Database operation used by actions/checkout/card_payment.php. */
    public static function prepareUsers3(mysqli $connection)
    {
        return $connection->prepare("SELECT id FROM users WHERE id=? AND status='active' AND role_id=3");
    }

    /** Database operation used by actions/checkout/place_order.php. */
    public static function preparePaypalCheckouts(mysqli $connection)
    {
        return $connection->prepare('SELECT pc.order_id FROM paypal_checkouts pc JOIN orders o ON o.id=pc.order_id WHERE pc.request_key=? AND o.user_id=?');
    }

    /** Database operation used by actions/checkout/place_order.php. */
    public static function preparePaypalCheckouts2(mysqli $connection)
    {
        return $connection->prepare("SELECT pc.order_id FROM paypal_checkouts pc JOIN orders o ON o.id=pc.order_id WHERE pc.order_id=? AND o.user_id=? AND pc.state='pending'");
    }

    /** Database operation used by actions/checkout/place_order.php. */
    public static function prepareUsers4(mysqli $connection)
    {
        return $connection->prepare("
            SELECT email
            FROM users
            WHERE id = ?
              AND role_id = 3
              AND status = 'active'
            LIMIT 1
        ");
    }

    /** Database operation used by actions/checkout/place_order.php. */
    public static function prepareCartItems13(mysqli $connection, $placeholders)
    {
        return $connection->prepare("
            SELECT
                ci.id AS cart_item_id,
                ci.product_variant_id,
                ci.quantity,
                pv.product_id,
                pv.size_capacity,
                pv.variant_label,
                pv.price,
                pv.stock_quantity,
                p.product_name,
                p.status AS product_status,
                c.status AS category_status
            FROM cart_items ci
            INNER JOIN carts ca
                ON ca.id = ci.cart_id
            INNER JOIN product_variants pv
                ON pv.id = ci.product_variant_id
            INNER JOIN products p
                ON p.id = pv.product_id
            INNER JOIN categories c
                ON c.id = p.category_id
            WHERE ca.user_id = ?
              AND ci.id IN ($placeholders)
            ORDER BY ci.id
            FOR UPDATE
        ");
    }

    /** Database operation used by actions/checkout/place_order.php. */
    public static function prepareProductVariants5(mysqli $connection, $variantPlaceholders)
    {
        return $connection->prepare("
            SELECT id, stock_quantity
            FROM product_variants
            WHERE id IN ($variantPlaceholders)
            ORDER BY id
            FOR UPDATE
        ");
    }

    /** Database operation used by actions/checkout/place_order.php. */
    public static function prepareOrders(mysqli $connection)
    {
        return $connection->prepare("
            INSERT INTO orders (
                user_id,
                order_number,
                first_name,
                last_name,
                email,
                phone,
                address_line1,
                address_line2,
                barangay,
                city,
                province,
                postal_code,
                country,
                subtotal,
                shipping_fee,
                total_amount,
                payment_status,
                order_status
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, 'pending', 'pending'
            )
        ");
    }

    /** Database operation used by actions/checkout/place_order.php. */
    public static function prepareOrderItems(mysqli $connection)
    {
        return $connection->prepare("
            INSERT INTO order_items (
                order_id,
                product_id,
                product_name,
                quantity,
                unit_price,
                subtotal
            ) VALUES (?, ?, ?, ?, ?, ?)
        ");
    }

    /** Database operation used by actions/checkout/place_order.php. */
    public static function prepareProductVariants6(mysqli $connection)
    {
        return $connection->prepare("
            UPDATE product_variants
            SET stock_quantity = stock_quantity - ?
            WHERE id = ?
              AND stock_quantity >= ?
        ");
    }

    /** Database operation used by actions/checkout/place_order.php. */
    public static function prepareCartItems14(mysqli $connection)
    {
        return $connection->prepare("
            DELETE FROM cart_items
            WHERE id = ?
        ");
    }

    /** Database operation used by actions/checkout/place_order.php. */
    public static function prepareProducts(mysqli $connection)
    {
        return $connection->prepare("
            UPDATE products
            SET stock_quantity = (
                SELECT COALESCE(SUM(pv.stock_quantity), 0)
                FROM product_variants pv
                WHERE pv.product_id = products.id
            )
            WHERE id = ?
        ");
    }

    /** Database operation used by actions/checkout/place_order.php. */
    public static function preparePayments2(mysqli $connection)
    {
        return $connection->prepare("
            INSERT INTO payments (
                order_id,
                payment_method,
                amount,
                payment_status
            ) VALUES (?, ?, ?, 'pending')
        ");
    }

    /** Database operation used by actions/checkout/place_order.php. */
    public static function preparePaypalCheckouts3(mysqli $connection)
    {
        return $connection->prepare('INSERT INTO paypal_checkouts(order_id,request_key,environment,items_snapshot) VALUES(?,?,?,?)');
    }

    /** Database operation used by actions/orders/cancel.php. */
    public static function preparePayments3(mysqli $connection)
    {
        return $connection->prepare("
        SELECT
            o.id,
            o.order_status,
            o.payment_status,
            o.created_at,
            (
                SELECT p.payment_method
                FROM payments p
                WHERE p.order_id = o.id
                ORDER BY p.id DESC
                LIMIT 1
            ) AS payment_method
        FROM orders o
        WHERE o.id = ?
          AND o.user_id = ?
        LIMIT 1
        FOR UPDATE
    ");
    }

    /** Database operation used by actions/orders/cancel.php. */
    public static function prepareOrders2(mysqli $connection)
    {
        return $connection->prepare("
        UPDATE orders
        SET order_status = 'cancelled',
            cancellation_reason = ?,
            cancellation_details = ?,
            cancelled_at = NOW()
        WHERE id = ?
          AND user_id = ?
          AND order_status = 'pending'
    ");
    }

    /** Database operation used by actions/orders/return.php. */
    public static function prepareUsers5(mysqli $connection)
    {
        return $connection->prepare("SELECT id FROM users WHERE id = ? AND role_id = 3 AND status = 'active' FOR UPDATE");
    }

    /** Database operation used by actions/orders/return.php. */
    public static function prepareOrders3(mysqli $connection)
    {
        return $connection->prepare('SELECT id, order_status FROM orders WHERE id = ? AND user_id = ? LIMIT 1 FOR UPDATE');
    }

    /** Database operation used by actions/orders/return.php. */
    public static function prepareOrderReturnRequests2(mysqli $connection)
    {
        return $connection->prepare('SELECT id FROM order_return_requests WHERE order_id = ? LIMIT 1');
    }

    /** Database operation used by actions/orders/return.php. */
    public static function prepareOrderItems2(mysqli $connection)
    {
        return $connection->prepare('SELECT id, quantity FROM order_items WHERE order_id = ? FOR UPDATE');
    }

    /** Database operation used by actions/orders/return.php. */
    public static function prepareOrderReturnRequests3(mysqli $connection)
    {
        return $connection->prepare('INSERT INTO order_return_requests (order_id, reason, resolution, details, return_method, evidence_json) VALUES (?, ?, ?, ?, ?, ?)');
    }

    /** Database operation used by actions/orders/return.php. */
    public static function prepareOrderReturnItems(mysqli $connection)
    {
        return $connection->prepare('INSERT INTO order_return_items (return_request_id, order_item_id, quantity) VALUES (?, ?, ?)');
    }
}
