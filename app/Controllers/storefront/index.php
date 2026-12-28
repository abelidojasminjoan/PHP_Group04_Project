<?php

/* =========================================
   LOAD CONFIGURATION
========================================= */

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

/* =========================================
   LOGIN MODAL MESSAGE
========================================= */

$loginError = $_SESSION['login_error'] ?? '';
$loginEmail = $_SESSION['login_email'] ?? '';
$loginSuccess = $_SESSION['login_success'] ?? '';

$showLoginModal =
    !empty($loginError) ||
    !empty($loginSuccess);


/* =========================================
   REGISTER MODAL MESSAGE
========================================= */

$registerError =
    $_SESSION['register_error'] ?? '';

$registerData =
    $_SESSION['register_data'] ?? [];

$registerFirstName =
    $registerData['first_name'] ?? '';

$registerLastName =
    $registerData['last_name'] ?? '';

$registerEmail =
    $registerData['email'] ?? '';

$showRegisterModal =
    !empty($registerError);


/* =========================================
   CLEAR TEMPORARY SESSION MESSAGES
========================================= */

unset($_SESSION['login_error']);
unset($_SESSION['login_email']);
unset($_SESSION['login_success']);

unset($_SESSION['register_error']);
unset($_SESSION['register_data']);

/* =========================================
   PAGE INFORMATION
========================================= */

$pageTitle = "PureVia Skin Care";


/* =========================================
   GET PRODUCTS FROM DATABASE
========================================= */


$sql = "
    SELECT
        p.id,
        p.product_name,
        p.description,
        p.price,
        p.image,
        p.stock_quantity,
        c.category_name,

        (
            SELECT pi.image_path
            FROM product_images pi
            WHERE pi.product_id = p.id
            ORDER BY pi.sort_order ASC, pi.id ASC
            LIMIT 1
        ) AS primary_image,
        (
            SELECT pi.image_path
            FROM product_images pi
            WHERE pi.product_id = p.id
            ORDER BY pi.sort_order ASC, pi.id ASC
            LIMIT 1 OFFSET 1
        ) AS secondary_image

    FROM products p

    INNER JOIN categories c
        ON p.category_id = c.id

    WHERE p.status = 'active'
      AND c.status = 'active'

    ORDER BY p.created_at DESC, p.id DESC

    LIMIT 8
";

$productResult = StorefrontQueries::queryStatement($conn, $sql);

if (!$productResult) {
    error_log(
        'Homepage product query failed: ' . $conn->error
    );
}


/* =========================================
   CART SECURITY TOKEN
========================================= */

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* =========================================
   HOMEPAGE PRODUCT VARIANTS
========================================= */

$homeVariants = [];

if ($productResult && $productResult->num_rows > 0) {
    $productIds = [];

    foreach ($productResult as $row) {
        $productIds[] = (int) $row['id'];
    }

    if ($productIds) {
        $idList = implode(',', $productIds);

        $variantResult = StorefrontQueries::queryProductVariants($conn, $idList);

        if ($variantResult) {
            while ($variant = $variantResult->fetch_assoc()) {
                $homeVariants[(int) $variant['product_id']][] =
                    $variant;
            }
        }
    }

    $productResult->data_seek(0);
}

function homeProductImageUrl(?string $path): ?string
{
    $path = trim($path ?? '');
    if ($path === '') return null;
    if (filter_var($path, FILTER_VALIDATE_URL)
        && in_array(strtolower((string) parse_url($path, PHP_URL_SCHEME)), ['http', 'https'], true)) {
        return $path;
    }
    $filename = basename(str_replace('\\', '/', $path));
    if ($filename === '.' || $filename === '..'
        || !is_file((PROJECT_ROOT . '/uploads/products/') . $filename)) return null;
    return BASE_URL . '/uploads/products/' . rawurlencode($filename);
}

function renderHomeProductCard(array $product, array $homeVariants): void
{
?>
<article class="product-card">               
                                <?php
                                $defaultImage = BASE_URL . '/assets/images/products/default-product.jpg';
                                $productImage = homeProductImageUrl($product['primary_image'] ?: $product['image']) ?? $defaultImage;
                                $hoverImage = homeProductImageUrl($product['secondary_image'] ?? null);
                                ?>

                                <div class="pv-product-photo">
                                <a
                                    href="<?= BASE_URL ?>/product.php?id=<?= (int) $product['id'] ?>"
                                    class="product-image-wrapper"
                                >
                                    <img
                                        src="<?= pvHtml(
                                            $productImage,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                        alt="<?= pvHtml(
                                            $product['product_name'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                        class="product-image"
                                        <?php if ($hoverImage !== null && $hoverImage !== $productImage): ?>
                                        data-hover-image="<?= pvHtml($hoverImage, ENT_QUOTES, 'UTF-8') ?>"
                                        <?php endif; ?>
                                        loading="lazy"
                                        data-image-fallback="<?= BASE_URL ?>/assets/images/products/default-product.jpg"
                                    >
                                </a>
                                <?php include (PROJECT_ROOT . '/app/Controllers/partials/product_favorite_button.php'); ?>
                                </div>


                                    <div class="product-details">

                                        <h3 class="product-name">
                                            <a
                                                href="<?= BASE_URL ?>/product.php?id=<?= (int) $product['id'] ?>"
                                            >
                                                <?= pvHtml(
                                                    $product['product_name']
                                                ) ?>
                                            </a>
                                        </h3>

                                        <p class="product-description">
                                            <?= pvHtml(
                                                $product['description'] ?? ''
                                            ) ?>
                                        </p>

                                        
                                        <?php
                                            $productId = (int) $product['id'];
                                            $availableVariants = $homeVariants[$productId] ?? [];

                                            $selectedVariant = null;

                                            foreach ($availableVariants as $variant) {
                                                if ((int) $variant['stock_quantity'] > 0) {
                                                    $selectedVariant = $variant;
                                                    break;
                                                }
                                            }

                                            $selectedPrice = $selectedVariant
                                                ? (float) $selectedVariant['price']
                                                : (float) $product['price'];
                                        ?>

                                        <form
                                            class="pv-add-cart-form pv-home-cart-form"
                                            method="POST"
                                            action="<?= BASE_URL ?>/actions/cart/add.php"
                                        >
                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= pvHtml(
                                                    $_SESSION['csrf_token'],
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="product_id"
                                                value="<?= $productId ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="product_variant_id"
                                                class="pv-home-variant-input"
                                                value="<?= $selectedVariant
                                                    ? (int) $selectedVariant['id']
                                                    : 0 ?>"
                                            >

                                            <input type="hidden" name="quantity" value="1">

                                            <div
                                                class="product-size-row"
                                                aria-label="Available sizes"
                                            >
                                                <?php foreach ($availableVariants as $variant): ?>
                                                    <?php
                                                        $isSelected = $selectedVariant &&
                                                            (int) $selectedVariant['id'] ===
                                                            (int) $variant['id'];

                                                        $inStock =
                                                            (int) $variant['stock_quantity'] > 0;
                                                    ?>

                                                    <button
                                                        type="button"
                                                        class="size-option <?= $isSelected ? 'selected' : '' ?>"
                                                        data-variant-id="<?= (int) $variant['id'] ?>"
                                                        data-price="<?= (float) $variant['price'] ?>"
                                                        data-stock="<?= (int) $variant['stock_quantity'] ?>"
                                                        aria-pressed="<?= $isSelected ? 'true' : 'false' ?>"
                                                        <?= !$inStock ? 'disabled' : '' ?>
                                                    >
                                                        <?= pvHtml(
                                                            $variant['size_capacity'],
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>
                                                    </button>
                                                <?php endforeach; ?>

                                                <?php if (!$availableVariants): ?>
                                                    <span>No sizes available</span>
                                                <?php endif; ?>
                                            </div>

                                            <div class="product-meta">
                                                <div class="product-rating">
                                                    <span class="stars">★★★★★</span>
                                                    <span class="review-count">
                                                        <?= pvHtml(
                                                            $product['category_name'],
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>
                                                    </span>
                                                </div>

                                                <button
                                                    type="submit"
                                                    class="add-to-bag-btn"
                                                    <?= !$selectedVariant ? 'disabled' : '' ?>
                                                >
                                                    <span class="pv-home-add-label">
                                                        <?= $selectedVariant
                                                            ? 'Add to Bag'
                                                            : 'Out of Stock' ?>
                                                    </span>

                                                    <span class="product-price">
                                                        ₱<?= number_format($selectedPrice, 2) ?>
                                                    </span>
                                                </button>
                                            </div>
                                        </form>

                                    </div>

                                </article>
<?php
}

?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/index.php';
