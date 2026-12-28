<?php
declare(strict_types=1);
/** SQL access for the Storefront feature. Controllers bind request values; SQL remains here. */
final class StorefrontQueries
{
    /** Database operation used by public/index.php. */
    public static function queryStatement(mysqli $connection, $sql)
    {
        return $connection->query($sql);
    }

    /** Database operation used by public/index.php. */
    public static function queryProductVariants(mysqli $connection, $idList)
    {
        return $connection->query("
            SELECT
                id,
                product_id,
                size_capacity,
                variant_label,
                price,
                stock_quantity
            FROM product_variants
            WHERE product_id IN ($idList)
            ORDER BY id ASC
        ");
    }

    /** Database operation used by public/order-details.php. */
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
    WHERE o.id = ?
      AND o.user_id = ?
    LIMIT 1
");
    }

    /** Database operation used by public/order-details.php. */
    public static function prepareProductImages(mysqli $connection)
    {
        return $connection->prepare("
    SELECT
        oi.id,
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
    WHERE oi.order_id = ?
    ORDER BY oi.id ASC
");
    }

    /** Database operation used by public/order-success.php. */
    public static function prepareOrders(mysqli $connection)
    {
        return $connection->prepare("
    SELECT
        o.*,
        pay.payment_method
    FROM orders o
    JOIN payments pay
        ON pay.order_id = o.id
    WHERE o.id = ?
      AND o.user_id = ?
    LIMIT 1
");
    }

    /** Database operation used by public/product.php. */
    public static function prepareStatement(mysqli $connection, $sql)
    {
        return $connection->prepare($sql);
    }

    /** Database operation used by public/product.php. */
    public static function prepareReviewImages(mysqli $connection, $placeholders)
    {
        return $connection->prepare("
        SELECT review_id, image_path
        FROM review_images
        WHERE review_id IN ($placeholders)
        ORDER BY id ASC
    ");
    }

    /** Database operation used by public/product.php. */
    public static function prepareReviewVotes(mysqli $connection)
    {
        return $connection->prepare("
        SELECT rv.review_id, rv.vote
        FROM review_votes rv
        INNER JOIN product_reviews r ON r.id = rv.review_id
        WHERE rv.user_id = ?
          AND r.product_id = ?
    ");
    }

    /** Database operation used by public/shop.php. */
    public static function queryStatement2(mysqli $connection, $sql)
    {
        return $connection->query($sql);
    }

    /** Database operation used by public/shop.php. */
    public static function prepareSkinProfiles(mysqli $connection)
    {
        return $connection->prepare("
        SELECT skin_type_id
        FROM skin_profiles
        WHERE user_id = ?
        LIMIT 1
    ");
    }

    /** Database operation used by public/shop.php. */
    public static function prepareSkinProfileConcerns(mysqli $connection)
    {
        return $connection->prepare("
        SELECT spc.concern_id
        FROM skin_profile_concerns spc
        INNER JOIN skin_profiles sp
            ON sp.id = spc.skin_profile_id
        WHERE sp.user_id = ?
    ");
    }

    /** Database operation used by public/verify-email.php. */
    public static function prepareUsers(mysqli $connection)
    {
        return $connection->prepare(
    'SELECT email, status FROM users WHERE id = ? AND role_id IN (2, 3, 4) LIMIT 1'
);
    }

    /** Database operation used by admin/dashboard.php. */
    public static function prepareUsers2(mysqli $connection)
    {
        return $connection->prepare("
        SELECT u.first_name, u.status, r.role_name
        FROM users AS u
        INNER JOIN roles AS r ON r.id = u.role_id
        WHERE u.id = ?
        LIMIT 1
    ");
    }

    /** Database operation used by admin/dashboard.php. */
    public static function queryUsers(mysqli $connection)
    {
        return $connection->query("
        SELECT
            (SELECT COUNT(*)
             FROM users AS u
             INNER JOIN roles AS r ON r.id = u.role_id
             WHERE LOWER(r.role_name) = 'customer') AS customers,
            (SELECT COUNT(*) FROM products) AS products
    ");
    }

    /** Database operation used by admin/dashboard.php. */
    public static function prepareOrders2(mysqli $connection)
    {
        return $connection->prepare("
        SELECT COUNT(*) AS orders,
            COALESCE(SUM(CASE
                WHEN payment_status = 'paid' AND order_status <> 'cancelled'
                THEN total_amount ELSE 0 END), 0) AS revenue
        FROM orders
        WHERE created_at >= ? AND created_at < ?
    ");
    }

    /** Database operation used by admin/dashboard.php. */
    public static function queryOrders(mysqli $connection)
    {
        return $connection->query("
        SELECT COUNT(*) AS total
        FROM orders
        WHERE payment_status = 'pending' AND order_status <> 'cancelled'
    ");
    }

    /** Database operation used by admin/dashboard.php. */
    public static function queryProductVariants2(mysqli $connection, $lowStockWhere)
    {
        return $connection->query("
        SELECT COUNT(*) AS total
        FROM product_variants AS pv
        INNER JOIN products AS p ON p.id = pv.product_id
        WHERE $lowStockWhere
    ");
    }

    /** Database operation used by admin/dashboard.php. */
    public static function queryProductVariants3(mysqli $connection, $lowStockWhere)
    {
        return $connection->query("
        SELECT CONCAT_WS(' · ', p.product_name,
                NULLIF(pv.size_capacity, ''), NULLIF(pv.variant_label, '')) AS name,
            pv.stock_quantity AS stock
        FROM product_variants AS pv
        INNER JOIN products AS p ON p.id = pv.product_id
        WHERE $lowStockWhere
        ORDER BY pv.stock_quantity ASC, p.product_name ASC, pv.id ASC
        LIMIT 5
    ");
    }

    /** Database operation used by admin/dashboard.php. */
    public static function queryOrders2(mysqli $connection)
    {
        return $connection->query("
        SELECT order_number,
            TRIM(CONCAT_WS(' ', first_name, last_name)) AS customer,
            DATE(created_at) AS date, total_amount AS total,
            order_status AS status, payment_status AS payment
        FROM orders
        ORDER BY created_at DESC, id DESC
        LIMIT 5
    ");
    }

    /** Database operation used by admin/dashboard.php. */
    public static function queryOrders3(mysqli $connection)
    {
        return $connection->query("
        SELECT order_status, COUNT(*) AS total
        FROM orders
        GROUP BY order_status
    ");
    }

    /** Database operation used by staff/dashboard.php. */
    public static function prepareUsers3(mysqli $connection)
    {
        return $connection->prepare("
    SELECT
        u.id,
        u.role_id,
        u.password,
        u.password_changed_at,
        u.first_name,
        u.last_name,
        u.email,
        u.status,
        r.role_name
    FROM users AS u
    INNER JOIN roles AS r
        ON r.id = u.role_id
    WHERE u.id = ?
    LIMIT 1
");
    }

    /** Database operation used by staff/dashboard.php. */
    public static function queryOrders4(mysqli $connection)
    {
        return $connection->query("
    SELECT COUNT(*) AS total
    FROM orders
    WHERE order_status IN (
        'pending',
        'processing',
        'shipped'
    )
");
    }

    /** Database operation used by staff/dashboard.php. */
    public static function queryPayments(mysqli $connection)
    {
        return $connection->query("
    SELECT COUNT(*) AS total
    FROM payments
    WHERE payment_status = 'pending'
");
    }

    /** Database operation used by staff/dashboard.php. */
    public static function queryProducts(mysqli $connection)
    {
        return $connection->query("
    SELECT COUNT(*) AS total
    FROM products
");
    }

    /** Database operation used by staff/dashboard.php. */
    public static function queryOrders5(mysqli $connection)
    {
        return $connection->query("
    SELECT COUNT(*) AS total
    FROM orders
");
    }

    /** Database operation used by staff/dashboard.php. */
    public static function queryProducts2(mysqli $connection)
    {
        return $connection->query("
    SELECT COUNT(*) AS total
    FROM products
    WHERE stock_quantity <= 10
      AND stock_quantity > 0
");
    }

    /** Database operation used by staff/dashboard.php. */
    public static function queryStatement3(mysqli $connection, $sql)
    {
        return $connection->query($sql);
    }

    /** Database operation used by staff/dashboard.php. */
    public static function queryStatement4(mysqli $connection, $sql)
    {
        return $connection->query($sql);
    }

    /** Database operation used by actions/account/manage-address.php. */
    public static function prepareUsers4(mysqli $connection)
    {
        return $connection->prepare("
        SELECT id
        FROM users
        WHERE id = ?
          AND role_id = 3
          AND status = 'active'
        LIMIT 1
        FOR UPDATE
    ");
    }

    /** Database operation used by actions/account/manage-address.php. */
    public static function prepareUserAddresses(mysqli $connection)
    {
        return $connection->prepare("
            SELECT id, is_default
            FROM user_addresses
            WHERE id = ? AND user_id = ?
            LIMIT 1
            FOR UPDATE
        ");
    }

    /** Database operation used by actions/account/manage-address.php. */
    public static function prepareUserAddresses2(mysqli $connection)
    {
        return $connection->prepare("
            SELECT COUNT(*) AS total
            FROM user_addresses
            WHERE user_id = ?
        ");
    }

    /** Database operation used by actions/account/manage-address.php. */
    public static function prepareUserAddresses3(mysqli $connection)
    {
        return $connection->prepare("
                UPDATE user_addresses
                SET is_default = 0
                WHERE user_id = ?
            ");
    }

    /** Database operation used by actions/account/manage-address.php. */
    public static function prepareUserAddresses4(mysqli $connection)
    {
        return $connection->prepare("
            INSERT INTO user_addresses (
                user_id,
                address_label,
                recipient_first_name,
                recipient_last_name,
                phone,
                address_line1,
                address_line2,
                barangay,
                city,
                province,
                postal_code,
                country,
                is_default
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
    }

    /** Database operation used by actions/account/manage-address.php. */
    public static function prepareUserAddresses5(mysqli $connection)
    {
        return $connection->prepare("
                UPDATE user_addresses
                SET is_default = 0
                WHERE user_id = ?
            ");
    }

    /** Database operation used by actions/account/manage-address.php. */
    public static function prepareUserAddresses6(mysqli $connection)
    {
        return $connection->prepare("
            UPDATE user_addresses
            SET
                address_label = ?,
                recipient_first_name = ?,
                recipient_last_name = ?,
                phone = ?,
                address_line1 = ?,
                address_line2 = ?,
                barangay = ?,
                city = ?,
                province = ?,
                postal_code = ?,
                country = ?,
                is_default = ?
            WHERE id = ?
              AND user_id = ?
        ");
    }

    /** Database operation used by actions/account/manage-address.php. */
    public static function prepareUserAddresses7(mysqli $connection)
    {
        return $connection->prepare("
            DELETE FROM user_addresses
            WHERE id = ?
              AND user_id = ?
        ");
    }

    /** Database operation used by actions/account/manage-address.php. */
    public static function prepareUserAddresses8(mysqli $connection)
    {
        return $connection->prepare("
                SELECT id
                FROM user_addresses
                WHERE user_id = ?
                ORDER BY created_at ASC, id ASC
                LIMIT 1
                FOR UPDATE
            ");
    }

    /** Database operation used by actions/account/manage-address.php. */
    public static function prepareUserAddresses9(mysqli $connection)
    {
        return $connection->prepare("
                    UPDATE user_addresses
                    SET is_default = 1
                    WHERE id = ?
                      AND user_id = ?
                ");
    }

    /** Database operation used by actions/account/manage-address.php. */
    public static function prepareUserAddresses10(mysqli $connection)
    {
        return $connection->prepare("
            UPDATE user_addresses
            SET is_default = 0
            WHERE user_id = ?
        ");
    }

    /** Database operation used by actions/account/manage-address.php. */
    public static function prepareUserAddresses11(mysqli $connection)
    {
        return $connection->prepare("
            UPDATE user_addresses
            SET is_default = 1
            WHERE id = ? AND user_id = ?
        ");
    }

    /** Database operation used by actions/account/manage-address.php. */
    public static function prepareAuditLogs(mysqli $connection)
    {
        return $connection->prepare("
        INSERT INTO audit_logs (
            user_id,
            action,
            module,
            record_id,
            description,
            ip_address
        )
        VALUES (?, ?, 'Addresses', ?, ?, ?)
    ");
    }

    /** Database operation used by actions/account/profile_photo.php. */
    public static function prepareUsers5(mysqli $connection)
    {
        return $connection->prepare("
    SELECT profile_photo
    FROM users
    WHERE id = ?
      AND role_id = 3
      AND status = 'active'
    LIMIT 1
");
    }

    /** Database operation used by actions/account/profile_photo.php. */
    public static function prepareUsers6(mysqli $connection)
    {
        return $connection->prepare("UPDATE users SET profile_photo = ?
        WHERE id = ? AND role_id = 3 AND status = 'active'");
    }

    /** Database operation used by actions/account/update_profile.php. */
    public static function prepareUsers7(mysqli $connection)
    {
        return $connection->prepare("
    SELECT id
    FROM users
    WHERE id = ?
      AND role_id = 3
      AND status = 'active'
    LIMIT 1
");
    }

    /** Database operation used by actions/account/update_profile.php. */
    public static function prepareUsers8(mysqli $connection)
    {
        return $connection->prepare("
    UPDATE users
    SET first_name = ?,
        last_name = ?,
        phone = ?,
        gender = ?,
        birth_date = ?
    WHERE id = ?
      AND role_id = 3
      AND status = 'active'
");
    }

    /** Database operation used by actions/favorites/products.php. */
    public static function prepareProductImages2(mysqli $connection, $placeholders)
    {
        return $connection->prepare("
        SELECT p.id, p.product_name, c.category_name,
               COALESCE(v.price, p.price) AS price, v.id AS variant_id,
               COALESCE(v.stock_quantity, 0) AS stock_quantity,
               COALESCE((SELECT pi.image_path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.sort_order, pi.id LIMIT 1), p.image) AS image,
               (SELECT COUNT(*) FROM product_reviews r WHERE r.product_id = p.id AND r.status = 'approved') AS review_count,
               (SELECT COALESCE(AVG(r.rating), 0) FROM product_reviews r WHERE r.product_id = p.id AND r.status = 'approved') AS rating
        FROM products p
        JOIN categories c ON c.id = p.category_id
        LEFT JOIN product_variants v ON v.id = (
            SELECT pv.id FROM product_variants pv WHERE pv.product_id = p.id
            ORDER BY (pv.stock_quantity > 0) DESC, pv.id LIMIT 1
        )
        WHERE p.id IN ($placeholders) AND p.status = 'active' AND c.status = 'active'
    ");
    }

    /** Database operation used by actions/reviews/vote.php. */
    public static function prepareUsers9(mysqli $connection)
    {
        return $connection->prepare("
    SELECT id
    FROM users
    WHERE id = ?
      AND role_id = 3
      AND status = 'active'
    LIMIT 1
");
    }

    /** Database operation used by actions/reviews/vote.php. */
    public static function prepareProductReviews(mysqli $connection)
    {
        return $connection->prepare("
        SELECT id, user_id
        FROM product_reviews
        WHERE id = ?
          AND status = 'approved'
        FOR UPDATE
    ");
    }

    /** Database operation used by actions/reviews/vote.php. */
    public static function prepareReviewVotes2(mysqli $connection)
    {
        return $connection->prepare("
        SELECT id, vote
        FROM review_votes
        WHERE review_id = ? AND user_id = ?
        LIMIT 1
    ");
    }

    /** Database operation used by actions/reviews/vote.php. */
    public static function prepareReviewVotes3(mysqli $connection)
    {
        return $connection->prepare("
                DELETE FROM review_votes
                WHERE id = ?
            ");
    }

    /** Database operation used by actions/reviews/vote.php. */
    public static function prepareReviewVotes4(mysqli $connection)
    {
        return $connection->prepare("
                UPDATE review_votes
                SET vote = ?
                WHERE id = ?
            ");
    }

    /** Database operation used by actions/reviews/vote.php. */
    public static function prepareReviewVotes5(mysqli $connection)
    {
        return $connection->prepare("
            INSERT INTO review_votes (review_id, user_id, vote)
            VALUES (?, ?, ?)
        ");
    }

    /** Database operation used by actions/reviews/vote.php. */
    public static function prepareReviewVotes6(mysqli $connection)
    {
        return $connection->prepare("
        SELECT COUNT(*) AS total
        FROM review_votes
        WHERE review_id = ? AND vote = 'up'
    ");
    }

    /** Database operation used by actions/reviews/vote.php. */
    public static function prepareProductReviews2(mysqli $connection)
    {
        return $connection->prepare("
        UPDATE product_reviews
        SET helpful_count = ?
        WHERE id = ?
    ");
    }

    /** Database operation used by actions/search/search.php. */
    public static function prepareStatement2(mysqli $connection, $sql)
    {
        return $connection->prepare($sql);
    }

    /** Database operation used by actions/search/search.php. */
    public static function prepareStatement3(mysqli $connection, $sql)
    {
        return $connection->prepare($sql);
    }

    /** Database operation used by actions/search/search.php. */
    public static function prepareStatement4(mysqli $connection, $sql)
    {
        return $connection->prepare($sql);
    }

    /** Database operation used by services/AuditContext.php. */
    public static function prepareUsers10(mysqli $connection)
    {
        return $connection->prepare('SELECT role_id FROM users WHERE id=?');
    }

    /** Database operation used by services/AuditContext.php. */
    public static function prepareAuditLogs2(mysqli $connection)
    {
        return $connection->prepare('INSERT INTO audit_logs(user_id,action,module,record_id,description,ip_address,browser) VALUES(?,?,?,?,?,?,?)');
    }

    /** Database operation used by services/OrderReceipt.php. */
    public static function preparePayments2(mysqli $connection)
    {
        return $connection->prepare("SELECT o.*, u.first_name AS customer_first_name,
                u.last_name AS customer_last_name,
                (SELECT payment_method FROM payments WHERE order_id = o.id ORDER BY id DESC LIMIT 1) AS payment_method
            FROM orders o INNER JOIN users u ON u.id = o.user_id
            WHERE o.id = ? AND o.user_id = ? LIMIT 1");
    }

    /** Database operation used by services/OrderReceipt.php. */
    public static function prepareOrderItems(mysqli $connection)
    {
        return $connection->prepare('SELECT product_name, quantity, unit_price, subtotal FROM order_items WHERE order_id = ? ORDER BY id');
    }

    /** Database operation used by services/OrderStatusEmail.php. */
    public static function preparePayments3(mysqli $connection)
    {
        return $connection->prepare('SELECT o.order_number, o.email, o.first_name, o.last_name, o.total_amount,
                u.first_name AS customer_first_name, u.last_name AS customer_last_name,
                (SELECT payment_method FROM payments WHERE order_id = o.id ORDER BY id DESC LIMIT 1) AS payment_method
            FROM orders o LEFT JOIN users u ON u.id = o.user_id WHERE o.id = ? AND o.user_id = ? LIMIT 1');
    }

    /** Database operation used by services/SalesDetailedCsv.php. */
    public static function prepareInformationSchema(mysqli $connection)
    {
        return $connection->prepare("
        SELECT COLUMN_NAME
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = ?
    ");
    }

    /** Database operation used by services/SalesDetailedCsv.php. */
    public static function prepareStatement5(mysqli $connection, $sql)
    {
        return $connection->prepare($sql);
    }

    /** Database operation used by includes/auth.php. */
    public static function prepareUsers11(mysqli $connection)
    {
        return $connection->prepare(
        "SELECT id, role_id, first_name, last_name,
                email, status, failed_login_attempts, locked_until
         FROM users
         WHERE id = ?
         LIMIT 1"
    );
    }

    /** Database operation used by includes/header.php. */
    public static function prepareCarts(mysqli $connection)
    {
        return $connection->prepare("
        SELECT COALESCE(SUM(ci.quantity), 0) AS total
        FROM carts c
        INNER JOIN cart_items ci ON ci.cart_id = c.id
        WHERE c.user_id = ?
    ");
    }

    /** Database operation used by includes/home-reviews.php. */
    public static function queryStatement5(mysqli $connection, $homeReviewFrom)
    {
        return $connection->query('SELECT COUNT(*) AS total, COALESCE(AVG(r.rating),0) AS average_rating ' . $homeReviewFrom);
    }

    /** Database operation used by includes/home-reviews.php. */
    public static function queryStatement6(mysqli $connection, $homeReviewFrom)
    {
        return $connection->query('SELECT r.rating,r.title,r.review_text,r.verified_purchase,u.first_name,u.last_name,p.id AS product_id,p.product_name '
    . $homeReviewFrom . ' ORDER BY r.created_at DESC,r.id DESC LIMIT 6');
    }
}
