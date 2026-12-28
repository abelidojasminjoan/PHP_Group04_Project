<?php
// Template inputs supplied by the controller or parent component.
/** @var string $pageTitle */
/** @var int $totalCategories */
/** @var string $categorySuccess */
/** @var array<array-key, mixed> $categories */
/** @var bool $categoryModalOpen */
/** @var bool $categoryEditing */
/** @var mixed $categoryId */
/** @var mixed $categoryFormError */
/** @var array<array-key, mixed> $categoryErrors */
/** @var string $categoryName */
/** @var string $categoryDescription */
?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= pvHtml($pageTitle) ?> | PureVia
    </title>


    <!-- GOOGLE FONTS -->

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    >


    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <!-- SIDEBAR -->

    <link
        rel="stylesheet"
        href="../../assets/css/sidemenu.css"
    >


    <!-- Shared product form styles; category overrides stay in category.css. -->
    <link rel="stylesheet" href="../../assets/css/form2.css">

    <!-- CATEGORY CSS -->

    <link
        rel="stylesheet"
        href="../../assets/css/category.css"
    >

    <!-- Responsive adjustments -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/responsive.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin_delete.css">
</head>


<body>


    <!-- =====================================
         SIDEBAR
    ====================================== -->

    <?php include (PROJECT_ROOT . '/app/Controllers/partials/sidemenu.php'); ?>


    <!-- =====================================
         ADMIN LAYOUT
    ====================================== -->

    <div class="admin-layout">


        <!-- =================================
             TOP BAR
        ================================== -->

        <header class="admin-topbar">

            <p class="admin-topbar-title">
                Categories
            </p>

        </header>


        <!-- =================================
             MAIN CONTENT
        ================================== -->

        <main class="categories-main">


            <!-- =================================
                 PAGE HEADER
            ================================== -->

            <section class="categories-page-header">


                <div class="categories-heading">

                    <h1>
                        Categories
                    </h1>

                    <p>
                        <?= number_format($totalCategories) ?>
                        records
                    </p>

                </div>


                <!-- ADD CATEGORY -->

                <button
                    type="button"
                    id="openAddCategoryModal"
                    class="add-category-button"
                    aria-haspopup="dialog"
                    aria-controls="addCategoryModal"
                >

                    <i class="fa-solid fa-plus"></i>

                    <span>
                        Add Category
                    </span>

                </button>


            </section>


            <!-- =================================
                 CATEGORY CARD
            ================================== -->

            <?php if ($categorySuccess): ?>
                <p class="form-alert form-alert-success" role="status"><?= categoryEscape($categorySuccess) ?></p>
            <?php endif; ?>

            <section class="categories-card">


                <!-- =================================
                     SEARCH AND FILTER
                ================================== -->

                <div class="categories-toolbar">


                    <!-- SEARCH -->

                    <div class="categories-search">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="search"
                            id="categorySearch"
                            placeholder="Search categories..."
                            autocomplete="off"
                        >

                    </div>


                    <!-- STATUS FILTER -->

                    <div class="category-filter-dropdown">

                        <i class="fa-solid fa-filter category-filter-icon"></i>

                        <select
                            id="categoryStatusFilter"
                            class="category-filter-select"
                            aria-label="Filter categories by status"
                        >

                            <option value="all">
                                All Status
                            </option>

                            <option value="active">
                                Active
                            </option>

                            <option value="inactive">
                                Inactive
                            </option>

                        </select>

                        <i class="fa-solid fa-chevron-down category-filter-arrow"></i>

                    </div>


                </div>


                <!-- =================================
                     TABLE
                ================================== -->

                <div class="categories-table-wrapper">


                    <table class="categories-table">


                        <!-- TABLE HEADER -->

                        <thead>

                            <tr>

                                <th>NAME</th>

                                <th>DESCRIPTION</th>

                                <th>PRODUCTS</th>

                                <th>STATUS</th>

                                <th>ACTIONS</th>

                            </tr>

                        </thead>


                        <!-- TABLE BODY -->

                        <tbody>


                            <?php foreach ($categories as $category): ?>


                                <?php

                                    $status =
                                        strtolower(
                                            $category['status']
                                        );

                                    $searchData =
                                        strtolower(
                                            $category['name']
                                            . ' '
                                            . $category['description']
                                        );

                                ?>


                                <tr
                                    class="category-row"

                                    data-status="<?= pvHtml(
                                        $status
                                    ) ?>"

                                    data-search="<?= pvHtml(
                                        $searchData
                                    ) ?>"
                                >


                                    <!-- CATEGORY NAME -->

                                    <td>

                                        <span class="category-name">

                                            <?= pvHtml(
                                                $category['name']
                                            ) ?>

                                        </span>

                                    </td>


                                    <!-- DESCRIPTION -->

                                    <td>

                                        <span class="category-description">

                                            <?= pvHtml(
                                                $category['description'] ?? ''
                                            ) ?>

                                        </span>

                                    </td>


                                    <!-- PRODUCTS -->

                                    <td>

                                        <span class="category-product-count">

                                            <?= number_format(
                                                $category['products']
                                            ) ?>

                                        </span>

                                    </td>


                                    <!-- STATUS -->

                                    <td>

                                        <span
                                            class="
                                                category-status
                                                status-<?= pvHtml(
                                                    $status
                                                ) ?>
                                            "
                                        >

                                            <?= strtoupper(
                                                pvHtml(
                                                    $category['status']
                                                )
                                            ) ?>

                                        </span>

                                    </td>


                                    <!-- ACTIONS -->

                                    <td>

                                        <div class="category-actions">


                                            <!-- EDIT -->

                                            <button
                                                type="button"
                                                class="category-action-button edit-category-button"
                                                data-category-id="<?= (int) $category['id'] ?>"
                                                data-category-name="<?= categoryEscape($category['name']) ?>"
                                                data-category-description="<?= categoryEscape($category['description']) ?>"
                                                aria-haspopup="dialog"
                                                aria-controls="addCategoryModal"
                                                title="Edit category"
                                                aria-label="Edit <?= pvHtml(
                                                    $category['name']
                                                ) ?>"
                                            >

                                                <i class="fa-regular fa-pen-to-square"></i>

                                            </button>


                                            <!-- DELETE -->

                                            <button
                                                type="button"
                                                class="category-action-button delete-category-button"

                                                title="Delete category"

                                                aria-label="Delete <?= pvHtml(
                                                    $category['name']
                                                ) ?>"

                                                data-category-id="<?= pvHtml(
                                                    $category['id']
                                                ) ?>"

                                                data-category-name="<?= pvHtml(
                                                    $category['name']
                                                ) ?>"
                                            >

                                                <i class="fa-regular fa-trash-can"></i>

                                            </button>


                                        </div>

                                    </td>


                                </tr>


                            <?php endforeach; ?>


                            <!-- NO RESULTS -->

                            <tr
                                id="noCategoriesFound"
                                class="no-categories-row"
                                style="display: none;"
                            >

                                <td colspan="5">

                                    <div class="no-categories-message">

                                        <i class="fa-solid fa-folder-open"></i>

                                        <p>
                                            No categories found.
                                        </p>

                                    </div>

                                </td>

                            </tr>


                        </tbody>


                    </table>


                </div>


            </section>


        </main>


    </div>


    <!-- Category-only IDs and overrides leave the product modal unchanged. -->
    <div
        id="addCategoryModal"
        class="form-modal<?= $categoryModalOpen ? ' is-open' : '' ?>"
        aria-hidden="<?= $categoryModalOpen ? 'false' : 'true' ?>"
    >
        <div class="form-modal-backdrop" data-close-category-modal></div>
        <div class="form-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="addCategoryTitle" tabindex="-1">
            <form action="./categories.php" method="POST" id="addCategoryForm" class="purevia-form" data-delete-action="<?= BASE_URL ?>/admin/categories/delete_category.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= categoryEscape($_SESSION['csrf_category']) ?>">
                <input type="hidden" name="category_action" value="<?= $categoryEditing ? 'update' : 'create' ?>">
                <input type="hidden" name="category_id" value="<?= $categoryEditing && $categoryId ? $categoryId : '' ?>">

                <header class="form-modal-header">
                    <h2 id="addCategoryTitle"><?= $categoryEditing ? 'Edit Category' : 'Add Category' ?></h2>
                    <button type="button" class="form-modal-close" data-close-category-modal aria-label="Close category form">
                        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                </header>

                <div class="form-modal-body">
                    <p id="categoryFormError" class="category-field-error" role="alert"<?= $categoryFormError === '' ? ' hidden' : '' ?>><?= categoryEscape($categoryFormError) ?></p>

                    <div class="form-group">
                        <label for="categoryName">Category Name <span class="form-required" aria-hidden="true">*</span></label>
                        <input type="text" id="categoryName" name="category_name" class="form-control" placeholder="e.g. Essences" maxlength="100" aria-required="true" aria-describedby="categoryNameError" aria-invalid="<?= isset($categoryErrors['category_name']) ? 'true' : 'false' ?>" value="<?= categoryEscape($categoryName) ?>">
                        <span id="categoryNameError" class="category-field-error" role="alert"<?= isset($categoryErrors['category_name']) ? '' : ' hidden' ?>><?= categoryEscape($categoryErrors['category_name'] ?? '') ?></span>
                    </div>

                    <div class="form-group">
                        <label for="categoryDescription">Description</label>
                        <textarea id="categoryDescription" name="description" class="form-control form-textarea" placeholder="Brief description of this category" rows="3" maxlength="5000" aria-describedby="categoryDescriptionError" aria-invalid="<?= isset($categoryErrors['description']) ? 'true' : 'false' ?>"><?= categoryEscape($categoryDescription) ?></textarea>
                        <span id="categoryDescriptionError" class="category-field-error" role="alert"<?= isset($categoryErrors['description']) ? '' : ' hidden' ?>><?= categoryEscape($categoryErrors['description'] ?? '') ?></span>
                    </div>
                </div>

                <footer class="form-modal-footer">
                    <button type="button" class="form-cancel-button" data-close-category-modal>Cancel</button>
                    <button type="submit" class="form-submit-button"><?= $categoryEditing ? 'Save Changes' : 'Add Category' ?></button>
                </footer>
            </form>
        </div>
    </div>

    <!-- SIDEBAR JS -->

    <script nonce="<?= pvScriptNonce() ?>" src="../../assets/js/sidemenu.js"></script>


    <!-- CATEGORY JS -->

    <script nonce="<?= pvScriptNonce() ?>" src="../../assets/js/categories.js"></script>


<script nonce="<?= pvScriptNonce() ?>" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include (PROJECT_ROOT . '/app/Controllers/partials/admin_delete_modal.php'); ?>
</body>

</html>
