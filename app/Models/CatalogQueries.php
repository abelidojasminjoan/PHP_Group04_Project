<?php
declare(strict_types=1);
/** SQL access for the Catalog feature. Controllers bind request values; SQL remains here. */
final class CatalogQueries
{
    /** Database operation used by admin/categories/categories.php. */
    public static function prepareUsers(mysqli $connection)
    {
        return $connection->prepare("
    SELECT u.id FROM users u
    INNER JOIN roles r ON r.id = u.role_id
    WHERE u.id = ? AND u.status = 'active' AND LOWER(r.role_name) = 'admin'
    LIMIT 1
");
    }

    /** Database operation used by admin/categories/categories.php. */
    public static function prepareCategories(mysqli $connection)
    {
        return $connection->prepare('SELECT id FROM categories WHERE id = ? FOR UPDATE');
    }

    /** Database operation used by admin/categories/categories.php. */
    public static function prepareCategories2(mysqli $connection)
    {
        return $connection->prepare('UPDATE categories SET category_name = ?, description = ? WHERE id = ?');
    }

    /** Database operation used by admin/categories/categories.php. */
    public static function prepareCategories3(mysqli $connection)
    {
        return $connection->prepare("
                        INSERT INTO categories (category_name, description, status)
                        VALUES (?, ?, 'active')
                    ");
    }

    /** Database operation used by admin/categories/categories.php. */
    public static function prepareAuditLogs(mysqli $connection)
    {
        return $connection->prepare("
                    INSERT INTO audit_logs (user_id, action, module, record_id, description, ip_address)
                    VALUES (?, ?, 'Categories', ?, ?, ?)
                ");
    }

    /** Database operation used by admin/categories/categories.php. */
    public static function queryProducts(mysqli $connection)
    {
        return $connection->query("
    SELECT c.id, c.category_name AS name, c.description, c.status,
        (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS products
    FROM categories c
    ORDER BY c.category_name
");
    }

    /** Database operation used by admin/categories/delete_category.php. */
    public static function prepareUsers2(mysqli $connection)
    {
        return $connection->prepare("
        SELECT u.id FROM users u
        INNER JOIN roles r ON r.id = u.role_id
        WHERE u.id = ? AND u.status = 'active' AND LOWER(r.role_name) = 'admin'
        LIMIT 1
    ");
    }

    /** Database operation used by admin/categories/delete_category.php. */
    public static function prepareCategories4(mysqli $connection)
    {
        return $connection->prepare('SELECT category_name FROM categories WHERE id = ? FOR UPDATE');
    }

    /** Database operation used by admin/categories/delete_category.php. */
    public static function prepareProducts(mysqli $connection)
    {
        return $connection->prepare('SELECT id FROM products WHERE category_id = ? LIMIT 1');
    }

    /** Database operation used by admin/categories/delete_category.php. */
    public static function prepareCategories5(mysqli $connection)
    {
        return $connection->prepare('DELETE FROM categories WHERE id = ?');
    }

    /** Database operation used by admin/categories/delete_category.php. */
    public static function prepareAuditLogs2(mysqli $connection)
    {
        return $connection->prepare("
        INSERT INTO audit_logs (user_id, action, module, record_id, description, ip_address)
        VALUES (?, 'DELETE', 'Categories', ?, ?, ?)
    ");
    }

    /** Database operation used by admin/concerns/concerns.php. */
    public static function prepareUsers3(mysqli $connection)
    {
        return $connection->prepare("
    SELECT u.id FROM users u
    INNER JOIN roles r ON r.id = u.role_id
    WHERE u.id = ? AND u.status = 'active' AND LOWER(r.role_name) = 'admin'
    LIMIT 1
");
    }

    /** Database operation used by admin/concerns/concerns.php. */
    public static function prepareSkinConcerns(mysqli $connection)
    {
        return $connection->prepare('SELECT id FROM skin_concerns WHERE id = ? FOR UPDATE');
    }

    /** Database operation used by admin/concerns/concerns.php. */
    public static function prepareSkinConcerns2(mysqli $connection)
    {
        return $connection->prepare('UPDATE skin_concerns SET concern_name = ?, description = ? WHERE id = ?');
    }

    /** Database operation used by admin/concerns/concerns.php. */
    public static function prepareSkinConcerns3(mysqli $connection)
    {
        return $connection->prepare("
                        INSERT INTO skin_concerns (concern_name, description, status)
                        VALUES (?, ?, 'active')
                    ");
    }

    /** Database operation used by admin/concerns/concerns.php. */
    public static function prepareAuditLogs3(mysqli $connection)
    {
        return $connection->prepare("
                    INSERT INTO audit_logs (user_id, action, module, record_id, description, ip_address)
                    VALUES (?, ?, 'Skin Concerns', ?, ?, ?)
                ");
    }

    /** Database operation used by admin/concerns/concerns.php. */
    public static function querySkinConcerns(mysqli $connection)
    {
        return $connection->query("
    SELECT id, concern_name AS name, COALESCE(description, '') AS description, status
    FROM skin_concerns
    ORDER BY concern_name
");
    }

    /** Database operation used by admin/concerns/delete_concern.php. */
    public static function prepareUsers4(mysqli $connection)
    {
        return $connection->prepare("
        SELECT u.id FROM users u
        INNER JOIN roles r ON r.id = u.role_id
        WHERE u.id = ? AND u.status = 'active' AND LOWER(r.role_name) = 'admin'
        LIMIT 1
    ");
    }

    /** Database operation used by admin/concerns/delete_concern.php. */
    public static function prepareSkinConcerns4(mysqli $connection)
    {
        return $connection->prepare('SELECT concern_name FROM skin_concerns WHERE id = ? FOR UPDATE');
    }

    /** Database operation used by admin/concerns/delete_concern.php. */
    public static function prepareStatement(mysqli $connection, $linkTable)
    {
        return $connection->prepare("SELECT concern_id FROM {$linkTable} WHERE concern_id = ? LIMIT 1");
    }

    /** Database operation used by admin/concerns/delete_concern.php. */
    public static function prepareSkinConcerns5(mysqli $connection)
    {
        return $connection->prepare('DELETE FROM skin_concerns WHERE id = ?');
    }

    /** Database operation used by admin/concerns/delete_concern.php. */
    public static function prepareAuditLogs4(mysqli $connection)
    {
        return $connection->prepare("
        INSERT INTO audit_logs (user_id, action, module, record_id, description, ip_address)
        VALUES (?, 'DELETE', 'Skin Concerns', ?, ?, ?)
    ");
    }

    /** Database operation used by admin/ingredients/delete_ingredient.php. */
    public static function prepareUsers5(mysqli $connection)
    {
        return $connection->prepare("
        SELECT u.id FROM users u
        INNER JOIN roles r ON r.id = u.role_id
        WHERE u.id = ? AND u.status = 'active' AND LOWER(r.role_name) = 'admin'
        LIMIT 1
    ");
    }

    /** Database operation used by admin/ingredients/delete_ingredient.php. */
    public static function prepareIngredients(mysqli $connection)
    {
        return $connection->prepare('SELECT ingredient_name FROM ingredients WHERE id = ? FOR UPDATE');
    }

    /** Database operation used by admin/ingredients/delete_ingredient.php. */
    public static function prepareStatement2(mysqli $connection, $linkTable)
    {
        return $connection->prepare("SELECT ingredient_id FROM {$linkTable} WHERE ingredient_id = ? LIMIT 1");
    }

    /** Database operation used by admin/ingredients/delete_ingredient.php. */
    public static function prepareIngredients2(mysqli $connection)
    {
        return $connection->prepare('DELETE FROM ingredients WHERE id = ?');
    }

    /** Database operation used by admin/ingredients/delete_ingredient.php. */
    public static function prepareAuditLogs5(mysqli $connection)
    {
        return $connection->prepare("
        INSERT INTO audit_logs (user_id, action, module, record_id, description, ip_address)
        VALUES (?, 'DELETE', 'Ingredients', ?, ?, ?)
    ");
    }

    /** Database operation used by admin/ingredients/ingredients.php. */
    public static function prepareUsers6(mysqli $connection)
    {
        return $connection->prepare("
    SELECT u.id FROM users u
    INNER JOIN roles r ON r.id = u.role_id
    WHERE u.id = ? AND u.status = 'active' AND LOWER(r.role_name) = 'admin'
    LIMIT 1
");
    }

    /** Database operation used by admin/ingredients/ingredients.php. */
    public static function prepareIngredients3(mysqli $connection)
    {
        return $connection->prepare('SELECT id FROM ingredients WHERE id = ? FOR UPDATE');
    }

    /** Database operation used by admin/ingredients/ingredients.php. */
    public static function prepareIngredients4(mysqli $connection)
    {
        return $connection->prepare('UPDATE ingredients SET ingredient_name = ?, description = ?, common_in = ? WHERE id = ?');
    }

    /** Database operation used by admin/ingredients/ingredients.php. */
    public static function prepareIngredients5(mysqli $connection)
    {
        return $connection->prepare("
                        INSERT INTO ingredients (ingredient_name, description, common_in, status)
                        VALUES (?, ?, ?, 'active')
                    ");
    }

    /** Database operation used by admin/ingredients/ingredients.php. */
    public static function prepareAuditLogs6(mysqli $connection)
    {
        return $connection->prepare("
                    INSERT INTO audit_logs (user_id, action, module, record_id, description, ip_address)
                    VALUES (?, ?, 'Ingredients', ?, ?, ?)
                ");
    }

    /** Database operation used by admin/ingredients/ingredients.php. */
    public static function queryIngredients(mysqli $connection)
    {
        return $connection->query("
    SELECT id, ingredient_name AS name, COALESCE(description, '') AS description,
        COALESCE(common_in, '') AS common_in, status
    FROM ingredients
    ORDER BY ingredient_name
");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareStatement3(mysqli $connection, $table, $placeholders)
    {
        return $connection->prepare("
        SELECT id, status
        FROM {$table}
        WHERE id IN ({$placeholders})
    ");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareCategories6(mysqli $connection)
    {
        return $connection->prepare("
        SELECT id, status
        FROM categories
        WHERE id = ?
        LIMIT 1
    ");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareProducts2(mysqli $connection)
    {
        return $connection->prepare("
            UPDATE products SET category_id = ?, product_name = ?, product_code = ?,
                description = ?, price = ?, stock_quantity = ?, image = ?, status = ?
            WHERE id = ?
        ");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareProducts3(mysqli $connection)
    {
        return $connection->prepare("
            INSERT INTO products (
                category_id,
                product_name,
                product_code,
                description,
                price,
                stock_quantity,
                image,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareProductVariants(mysqli $connection)
    {
        return $connection->prepare("
        UPDATE product_variants SET size_capacity = ?, variant_label = ?, image_path = ?, price = ?,
            stock_quantity = ?, low_stock_threshold = ?
        WHERE id = ? AND product_id = ?
    ");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareProductVariants2(mysqli $connection)
    {
        return $connection->prepare("
        INSERT INTO product_variants (
            product_id,
            size_capacity,
            variant_label,
            image_path,
            price,
            stock_quantity,
            low_stock_threshold
        )
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareProductVariants3(mysqli $connection)
    {
        return $connection->prepare('DELETE FROM product_variants WHERE id = ? AND product_id = ?');
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareStatement4(mysqli $connection, $table, $column)
    {
        return $connection->prepare("DELETE FROM {$table} WHERE product_id = ? AND {$column} = ?");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareStatement5(mysqli $connection, $table)
    {
        return $connection->prepare("DELETE FROM {$table} WHERE product_id = ?");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareProductSkinTypes(mysqli $connection)
    {
        return $connection->prepare("
        INSERT INTO product_skin_types (
            product_id,
            skin_type_id
        )
        VALUES (?, ?)
    ");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareProductConcerns(mysqli $connection)
    {
        return $connection->prepare("
        INSERT INTO product_concerns (
            product_id,
            concern_id
        )
        VALUES (?, ?)
    ");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareProductIngredients(mysqli $connection)
    {
        return $connection->prepare("
        INSERT INTO product_ingredients (
            product_id,
            ingredient_id
        )
        VALUES (?, ?)
    ");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareProductSuitabilityTags(mysqli $connection)
    {
        return $connection->prepare('INSERT INTO product_suitability_tags(product_id,suitability_tag_id) VALUES(?,?)');
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareProductImages(mysqli $connection)
    {
        return $connection->prepare("
        INSERT INTO product_images (
            product_id,
            image_path,
            sort_order
        )
        VALUES (?, ?, ?)
    ");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareProductBenefits(mysqli $connection)
    {
        return $connection->prepare("
            INSERT INTO product_benefits (
                product_id,
                benefit_text,
                sort_order
            )
            VALUES (?, ?, ?)
        ");
    }

    /** Database operation used by admin/products/add_product.php. */
    public static function prepareAuditLogs7(mysqli $connection)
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
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    }

    /** Database operation used by admin/products/delete_product.php. */
    public static function prepareProducts4(mysqli $connection)
    {
        return $connection->prepare('SELECT product_name, product_code FROM products WHERE id = ? FOR UPDATE');
    }

    /** Database operation used by admin/products/delete_product.php. */
    public static function prepareProducts5(mysqli $connection)
    {
        return $connection->prepare('DELETE FROM products WHERE id = ?');
    }

    /** Database operation used by admin/products/delete_product.php. */
    public static function prepareAuditLogs8(mysqli $connection)
    {
        return $connection->prepare("
        INSERT INTO audit_logs (user_id, action, module, record_id, description, ip_address)
        VALUES (?, 'DELETE', 'Products', ?, ?, ?)
    ");
    }

    /** Database operation used by admin/products/products.php. */
    public static function queryCategories(mysqli $connection)
    {
        return $connection->query("
    SELECT id, category_name
    FROM categories
    WHERE status = 'active'
    ORDER BY category_name
");
    }

    /** Database operation used by admin/products/products.php. */
    public static function queryProductConcernOptions(mysqli $connection)
    {
        return $connection->query("SELECT id, concern_name AS label, COALESCE(description, '') AS description
            FROM skin_concerns WHERE status='active' ORDER BY concern_name");
    }

    /** Database operation used by admin/products/products.php. */
    public static function queryStatement(mysqli $connection, $column, $table)
    {
        return $connection->query("
        SELECT id, {$column} AS label
        FROM {$table}
        WHERE status = 'active'
        ORDER BY {$column}
    ");
    }

    /** Database operation used by admin/products/products.php. */
    public static function queryProducts2(mysqli $connection)
    {
        return $connection->query("
    SELECT
        p.id,
        p.product_name,
        p.product_code,
        p.price,
        p.stock_quantity,
        p.image,
        p.status,
        c.category_name,

        GROUP_CONCAT(
            CONCAT(
                pv.size_capacity,
                '::',
                COALESCE(pv.variant_label, '')
            )
            ORDER BY pv.id
            SEPARATOR '||'
        ) AS variants

    FROM products p

    INNER JOIN categories c
        ON c.id = p.category_id

    LEFT JOIN product_variants pv
        ON pv.product_id = p.id

    GROUP BY
        p.id,
        p.product_name,
        p.product_code,
        p.price,
        p.stock_quantity,
        p.image,
        p.status,
        c.category_name

    ORDER BY p.id DESC
");
    }

    /** Database operation used by staff/products/products.php. */
    public static function prepareUsers7(mysqli $connection)
    {
        return $connection->prepare("
    SELECT
        u.id,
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

    /** Database operation used by staff/products/products.php. */
    public static function queryStatement2(mysqli $connection, $sql)
    {
        return $connection->query($sql);
    }

    /** Database operation used by staff/products/products.php. */
    public static function queryProductVariants(mysqli $connection)
    {
        return $connection->query("
        SELECT
            product_id,
            size_capacity AS variant_name
        FROM product_variants
        ORDER BY product_id ASC, id ASC
    ");
    }

    /** Database operation used by staff/products/products.php. */
    public static function queryCategories2(mysqli $connection)
    {
        return $connection->query("
    SELECT
        id,
        category_name
    FROM categories
    ORDER BY category_name ASC
");
    }
}
