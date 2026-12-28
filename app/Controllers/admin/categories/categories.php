<?php
require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

$pageTitle = 'Categories';

function categoryEscape(?string $value): string
{
    return pvHtml($value ?? '', ENT_QUOTES, 'UTF-8');
}

$adminId = (int) ($_SESSION['user_id'] ?? 0);
$stmt = CatalogQueries::prepareUsers($conn);
$stmt->bind_param('i', $adminId);
$stmt->execute();
$categoryAdminAllowed = $stmt->get_result()->num_rows === 1;
$stmt->close();

if (!$categoryAdminAllowed) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

header('Cache-Control: no-store');
if (empty($_SESSION['csrf_category'])) {
    $_SESSION['csrf_category'] = bin2hex(random_bytes(32));
}

$categoryErrors = [];
$categoryFormError = '';
$categoryName = '';
$categoryDescription = '';
$categoryId = 0;
$categoryEditing = false;
$categorySuccess = $_SESSION['category_success'] ?? '';
unset($_SESSION['category_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryName = is_string($_POST['category_name'] ?? null)
        ? trim($_POST['category_name']) : '';
    $categoryDescription = is_string($_POST['description'] ?? null)
        ? trim($_POST['description']) : '';
    $token = $_POST['csrf_token'] ?? null;
    $categoryAction = $_POST['category_action'] ?? 'create';
    $categoryEditing = $categoryAction === 'update';
    $submittedCategoryId = $_POST['category_id'] ?? '';
    if ($categoryEditing) {
        $categoryId = is_string($submittedCategoryId)
            ? (filter_var($submittedCategoryId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0)
            : 0;
    }

    if (!is_string($token) || !hash_equals($_SESSION['csrf_category'], $token)) {
        http_response_code(403);
        $categoryFormError = 'Your session has expired. Refresh the page and try again.';
    } elseif (!in_array($categoryAction, ['create', 'update'], true)
        || ($categoryEditing && !$categoryId)
        || (!$categoryEditing && $submittedCategoryId !== '')) {
        http_response_code(400);
        $categoryFormError = 'Invalid category. Close this form and select the category again.';
    } else {
        if ($categoryName === '') {
            $categoryErrors['category_name'] = 'Please enter a category name.';
        } elseif (mb_strlen($categoryName, 'UTF-8') > 100) {
            $categoryErrors['category_name'] = 'Use no more than 100 characters.';
        }
        if (!is_string($_POST['description'] ?? '')
            || mb_strlen($categoryDescription, 'UTF-8') > 5000) {
            $categoryErrors['description'] = 'Use no more than 5,000 characters.';
        }

        if (!$categoryErrors) {
            $categoryTransactionStarted = false;
            try {
                $conn->begin_transaction();
                $categoryTransactionStarted = true;
                if ($categoryEditing) {
                    $stmt = CatalogQueries::prepareCategories($conn);
                    $stmt->bind_param('i', $categoryId);
                    $stmt->execute();
                    $categoryExists = $stmt->get_result()->num_rows === 1;
                    $stmt->close();
                    if (!$categoryExists) {
                        throw new DomainException('This category no longer exists. Refresh the list.');
                    }
                    $stmt = CatalogQueries::prepareCategories2($conn);
                    $stmt->bind_param('ssi', $categoryName, $categoryDescription, $categoryId);
                    $stmt->execute();
                    $recordId = (string) $categoryId;
                    $stmt->close();
                } else {
                    $stmt = CatalogQueries::prepareCategories3($conn);
                    $stmt->bind_param('ss', $categoryName, $categoryDescription);
                    $stmt->execute();
                    $recordId = (string) $conn->insert_id;
                    $stmt->close();
                }

                $auditAction = $categoryEditing ? 'UPDATE' : 'CREATE';
                $auditDescription = ($categoryEditing ? 'Updated' : 'Added') . ' category "' . $categoryName . '".';
                $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
                $stmt = CatalogQueries::prepareAuditLogs($conn);
                $stmt->bind_param('issss', $adminId, $auditAction, $recordId, $auditDescription, $ipAddress);
                $stmt->execute();
                $stmt->close();
                $conn->commit();
                $categoryTransactionStarted = false;

                $_SESSION['category_success'] = $categoryEditing
                    ? 'Category updated successfully.' : 'Category added successfully.';
                header('Location: ' . BASE_URL . '/admin/categories/categories.php', true, 303);
                exit;
            } catch (Throwable $error) {
                if ($categoryTransactionStarted) {
                    $conn->rollback();
                }
                if ($error instanceof mysqli_sql_exception && $error->getCode() === 1062) {
                    $categoryErrors['category_name'] = 'A category with this name already exists.';
                } elseif ($error instanceof DomainException) {
                    http_response_code(404);
                    $categoryFormError = $error->getMessage();
                } else {
                    error_log('Save Category Error: ' . $error->getMessage());
                    $categoryFormError = 'Unable to save this category. Please try again.';
                }
            }
        }
    }
}

$categories = CatalogQueries::queryProducts($conn)->fetch_all(MYSQLI_ASSOC);
$totalCategories = count($categories);
$categoryModalOpen = (bool) ($categoryErrors || $categoryFormError);
?>
<?php
require PROJECT_ROOT . '/app/Views/admin/categories/categories.php';
