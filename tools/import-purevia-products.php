<?php
declare(strict_types=1);

// Local catalog import only. Existing products retain their data and inventory.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
if (count($argv) !== 2 || !in_array($argv[1], ['--dry-run', '--apply'], true)) {
    fwrite(STDERR, "Usage: php tools/import-purevia-products.php --dry-run|--apply\n");
    exit(1);
}
require_once dirname(__DIR__) . '/app/Core/bootstrap.php';
// The CLI needs no browser session or session-file writes.
session_set_save_handler(fn() => true, fn() => true, fn() => '', fn() => true, fn() => true, fn() => 0);
require PROJECT_ROOT . '/config/db.php';

function catalogQuery(mysqli $conn, string $sql, array $parameters = []): mysqli_stmt
{
    $statement = $conn->prepare($sql);
    $statement->execute($parameters);
    return $statement;
}

function catalogRows(mysqli $conn, string $sql, array $parameters = []): array
{
    $statement = catalogQuery($conn, $sql, $parameters);
    try {
        return $statement->get_result()->fetch_all(MYSQLI_ASSOC);
    } finally {
        $statement->close();
    }
}

function catalogWrite(mysqli $conn, string $sql, array $parameters): void
{
    catalogQuery($conn, $sql, $parameters)->close();
}

$locked = false;
$transaction = false;
$exitCode = 0;
try {
    $manifest = json_decode(file_get_contents(PROJECT_ROOT . '/database/catalog/purevia-products.json'), true, 512, JSON_THROW_ON_ERROR);
    if (($manifest['version'] ?? null) !== 1 || ($manifest['currency'] ?? '') !== 'PHP'
        || !is_array($manifest['products'] ?? null) || !is_array($manifest['ingredients'] ?? null)) {
        throw new RuntimeException('Invalid catalog manifest.');
    }
    $definitions = [];
    foreach ($manifest['ingredients'] as $ingredient) {
        foreach (['name' => 150, 'description' => 4000, 'common_in' => 255] as $field => $limit) {
            if (!is_string($ingredient[$field] ?? null) || trim($ingredient[$field]) === ''
                || mb_strlen($ingredient[$field]) > $limit) {
                throw new RuntimeException('Invalid ingredient definition.');
            }
        }
        if (isset($definitions[$ingredient['name']])) {
            throw new RuntimeException('Duplicate ingredient definition.');
        }
        $definitions[$ingredient['name']] = $ingredient;
    }
    $names = [];
    $allowedCategories = ['Cleansers', 'Toners', 'Serums', 'Moisturizers', 'Sunscreen', 'Masks'];
    foreach ($manifest['products'] as $product) {
        foreach (['key' => 100, 'name' => 200, 'size' => 100, 'description' => 10000, 'usage' => 2000] as $field => $limit) {
            if (!is_string($product[$field] ?? null) || trim($product[$field]) === ''
                || mb_strlen($product[$field]) > $limit) {
                throw new RuntimeException('Invalid product field: ' . $field);
            }
        }
        $nameKey = mb_strtolower(trim($product['name']));
        if (isset($names[$nameKey]) || !preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/D', $product['key'])
            || !in_array($product['category'] ?? null, $allowedCategories, true)
            || !is_int($product['price'] ?? null) || $product['price'] < 1
            || !is_int($product['stock'] ?? null) || $product['stock'] < 1 || $product['stock'] > 10000
            || !in_array($product['routine_role'] ?? null, ['none', 'cleanser', 'moisturizer', 'sunscreen'], true)
            || !in_array($product['usage_period'] ?? null, ['am', 'pm', 'both'], true)
            || !str_starts_with($product['description'], 'Generated catalog concept:')) {
            throw new RuntimeException('Invalid or duplicate product: ' . $product['name']);
        }
        $names[$nameKey] = true;
        foreach (['ingredients', 'skin_types', 'concerns'] as $field) {
            if (!is_array($product[$field] ?? null) || !$product[$field]
                || count(array_unique($product[$field])) !== count($product[$field])) {
                throw new RuntimeException('Invalid product selections: ' . $field);
            }
        }
        foreach ($product['ingredients'] as $name) {
            if (!isset($definitions[$name])) {
                throw new RuntimeException('Missing ingredient definition: ' . $name);
            }
        }
        foreach ($product['skin_types'] as $type) {
            if (!in_array($type, ['normal', 'dry', 'oily', 'combination'], true)) {
                throw new RuntimeException('Invalid primary skin type.');
            }
        }
        $expectedImage = 'uploads/products/purevia-' . $product['key'] . '.png';
        $file = PROJECT_ROOT . '/' . $expectedImage;
        $dimensions = is_file($file) ? getimagesize($file) : false;
        if (($product['image'] ?? '') !== $expectedImage || !$dimensions || $dimensions[2] !== IMAGETYPE_PNG
            || $dimensions[0] > 6000 || $dimensions[1] > 6000 || filesize($file) > 5 * 1024 * 1024
            || (new finfo(FILEINFO_MIME_TYPE))->file($file) !== 'image/png') {
            throw new RuntimeException('Missing or invalid PNG: ' . $expectedImage);
        }
    }

    $locked = (int) catalogRows($conn, "SELECT GET_LOCK('purevia_catalog_import_v1', 10) AS acquired")[0]['acquired'] === 1;
    if (!$locked) {
        throw new RuntimeException('Another catalog import is running.');
    }
    $categories = array_column(catalogRows($conn, "SELECT id, category_name FROM categories WHERE status='active'"), 'id', 'category_name');
    $skinTypes = array_column(catalogRows($conn, "SELECT id, assessment_key FROM skin_types WHERE status='active' AND assessment_key IS NOT NULL"), 'id', 'assessment_key');
    $concerns = array_column(catalogRows($conn, "SELECT id, concern_name FROM skin_concerns WHERE status='active'"), 'id', 'concern_name');
    $existingProducts = [];
    foreach (catalogRows($conn, 'SELECT id, product_name FROM products') as $row) {
        $existingProducts[mb_strtolower(trim($row['product_name']))] = (int) $row['id'];
    }
    $pending = array_values(array_filter($manifest['products'], static fn(array $p): bool => !isset($existingProducts[mb_strtolower(trim($p['name']))])));
    $skipped = count($manifest['products']) - count($pending);
    foreach ($pending as $product) {
        if (!isset($categories[$product['category']]) && $product['category'] !== 'Masks') {
            throw new RuntimeException('Required active category not found: ' . $product['category']);
        }
        foreach ($product['skin_types'] as $type) {
            if (!isset($skinTypes[$type])) {
                throw new RuntimeException('Required active skin type not found: ' . $type);
            }
        }
        foreach ($product['concerns'] as $concern) {
            if (!isset($concerns[$concern])) {
                throw new RuntimeException('Required active concern not found: ' . $concern);
            }
        }
    }
    $existingIngredients = array_column(catalogRows($conn, 'SELECT id, ingredient_name, status, description, common_in FROM ingredients'), null, 'ingredient_name');
    $neededIngredients = [];
    foreach ($pending as $product) {
        foreach ($product['ingredients'] as $name) {
            $neededIngredients[$name] = $definitions[$name];
            if (isset($existingIngredients[$name]) && $existingIngredients[$name]['status'] !== 'active') {
                throw new RuntimeException('An ingredient is inactive: ' . $name);
            }
        }
    }
    if ($argv[1] === '--dry-run') {
        echo json_encode(['mode' => 'dry-run', 'new_products' => count($pending), 'existing_products_preserved' => $skipped,
            'new_ingredients' => count(array_diff_key($neededIngredients, $existingIngredients)),
            'new_categories' => $pending && !isset($categories['Masks']) ? ['Masks'] : []], JSON_PRETTY_PRINT) . "\n";
    } elseif (!$pending) {
        echo "Catalog already imported. No products, prices, stock, or ingredient records changed.\n";
    } else {
        $conn->begin_transaction();
        $transaction = true;
        if (!isset($categories['Masks'])) {
            // Do not silently reactivate an administrator's inactive category.
            if (catalogRows($conn, 'SELECT id FROM categories WHERE category_name=?', ['Masks'])) {
                throw new RuntimeException('The Masks category exists but is inactive.');
            }
            catalogWrite($conn, "INSERT INTO categories(category_name, description, status) VALUES(?,?,'active')",
                ['Masks', 'Wash-off, clay, and gel skincare masks.']);
            $categories['Masks'] = (int) $conn->insert_id;
        }
        $ingredientIds = [];
        foreach ($neededIngredients as $name => $definition) {
            $existing = $existingIngredients[$name] ?? null;
            if ($existing) {
                $ingredientIds[$name] = (int) $existing['id'];
                if ($existing['description'] !== $definition['description'] || $existing['common_in'] !== $definition['common_in']) {
                    catalogWrite($conn, 'UPDATE ingredients SET description=?, common_in=? WHERE id=?',
                        [$definition['description'], $definition['common_in'], $existing['id']]);
                }
            } else {
                catalogWrite($conn, "INSERT INTO ingredients(ingredient_name, description, common_in, status) VALUES(?,?,?,'active')",
                    [$name, $definition['description'], $definition['common_in']]);
                $ingredientIds[$name] = (int) $conn->insert_id;
            }
        }
        $createdIds = [];
        foreach ($pending as $product) {
            $temporaryCode = 'CATALOG-' . bin2hex(random_bytes(12));
            catalogWrite($conn, "INSERT INTO products(category_id, product_name, product_code, description, usage_instructions, price, stock_quantity, image, status) VALUES(?,?,?,?,?,?,?,?,'active')",
                [$categories[$product['category']], $product['name'], $temporaryCode, $product['description'], $product['usage'],
                    $product['price'], $product['stock'], $product['image']]);
            $id = (int) $conn->insert_id;
            $code = ProductCode::assign($conn, $id);
            catalogWrite($conn, 'INSERT INTO product_variants(product_id, size_capacity, price, stock_quantity, variant_sku) VALUES(?,?,?,?,?)',
                [$id, $product['size'], $product['price'], $product['stock'], $code . '-001']);
            catalogWrite($conn, 'INSERT INTO product_images(product_id, image_path, sort_order) VALUES(?,?,0)', [$id, $product['image']]);
            foreach ($product['ingredients'] as $name) {
                catalogWrite($conn, 'INSERT INTO product_ingredients(product_id, ingredient_id) VALUES(?,?)', [$id, $ingredientIds[$name]]);
            }
            foreach ($product['skin_types'] as $type) {
                catalogWrite($conn, 'INSERT INTO product_skin_types(product_id, skin_type_id) VALUES(?,?)', [$id, $skinTypes[$type]]);
            }
            foreach ($product['concerns'] as $concern) {
                catalogWrite($conn, 'INSERT INTO product_concerns(product_id, concern_id) VALUES(?,?)', [$id, $concerns[$concern]]);
            }
            ProductSuitability::save($conn, $id, ['ingredients_complete' => 0, 'routine_role' => $product['routine_role'],
                'usage_period' => $product['usage_period'], 'routine_instructions' => $product['usage'],
                'gentle' => 0, 'targeted_approved' => 0, 'sunscreen_verified' => 0]);
            $createdIds[] = $id;
        }
        catalogWrite($conn, 'INSERT INTO audit_logs(user_id, action, module, description) VALUES(NULL,?,?,?)',
            ['IMPORT', 'catalog', 'CLI import: ' . count($createdIds) . ' active concept catalog products; generated ingredients, illustrative skin tags, suggested PHP prices, and random starting stock. Existing products preserved.']);
        $conn->commit();
        $transaction = false;
        echo json_encode(['mode' => 'apply', 'created_products' => count($createdIds), 'existing_products_preserved' => $skipped,
            'product_ids' => $createdIds, 'ingredient_lists_verified' => false], JSON_PRETTY_PRINT) . "\n";
    }
} catch (Throwable $error) {
    if ($transaction) {
        $conn->rollback();
    }
    fwrite(STDERR, 'Import failed: ' . $error->getMessage() . "\n");
    $exitCode = 1;
} finally {
    if ($locked) {
        catalogQuery($conn, "SELECT RELEASE_LOCK('purevia_catalog_import_v1')")->close();
    }
}
exit($exitCode);
