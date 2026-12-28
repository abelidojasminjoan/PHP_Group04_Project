<?php
require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

$pageTitle = 'Ingredients';

function ingredientEscape(?string $value): string
{
    return pvHtml($value ?? '', ENT_QUOTES, 'UTF-8');
}

$adminId = (int) ($_SESSION['user_id'] ?? 0);
$stmt = CatalogQueries::prepareUsers6($conn);
$stmt->bind_param('i', $adminId);
$stmt->execute();
$ingredientAdminAllowed = $stmt->get_result()->num_rows === 1;
$stmt->close();

if (!$ingredientAdminAllowed) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

header('Cache-Control: no-store');
if (empty($_SESSION['csrf_ingredient'])) {
    $_SESSION['csrf_ingredient'] = bin2hex(random_bytes(32));
}

$ingredientErrors = [];
$ingredientFormError = '';
$ingredientName = '';
$ingredientDescription = '';
$ingredientCommonIn = '';
$ingredientId = 0;
$ingredientEditing = false;
$ingredientSuccess = $_SESSION['ingredient_success'] ?? '';
unset($_SESSION['ingredient_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ingredientName = is_string($_POST['ingredient_name'] ?? null)
        ? trim($_POST['ingredient_name']) : '';
    $ingredientDescription = is_string($_POST['description'] ?? null)
        ? trim($_POST['description']) : '';
    $ingredientCommonIn = is_string($_POST['common_in'] ?? null)
        ? trim($_POST['common_in']) : '';
    $token = $_POST['csrf_token'] ?? null;
    $ingredientAction = $_POST['ingredient_action'] ?? 'create';
    $ingredientEditing = $ingredientAction === 'update';
    $submittedIngredientId = $_POST['ingredient_id'] ?? '';
    if ($ingredientEditing) {
        $ingredientId = is_string($submittedIngredientId)
            ? (filter_var($submittedIngredientId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0)
            : 0;
    }

    if (!is_string($token) || !hash_equals($_SESSION['csrf_ingredient'], $token)) {
        http_response_code(403);
        $ingredientFormError = 'Your session has expired. Refresh the page and try again.';
    } elseif (!in_array($ingredientAction, ['create', 'update'], true)
        || ($ingredientEditing && !$ingredientId)
        || (!$ingredientEditing && $submittedIngredientId !== '')) {
        http_response_code(400);
        $ingredientFormError = 'Invalid ingredient. Close this form and select the ingredient again.';
    } else {
        if ($ingredientName === '') {
            $ingredientErrors['ingredient_name'] = 'Please enter an ingredient name.';
        } elseif (mb_strlen($ingredientName, 'UTF-8') > 150) {
            $ingredientErrors['ingredient_name'] = 'Use no more than 150 characters.';
        }
        if (!is_string($_POST['description'] ?? '')
            || mb_strlen($ingredientDescription, 'UTF-8') > 5000) {
            $ingredientErrors['description'] = 'Use no more than 5,000 characters.';
        }

        if (!is_string($_POST['common_in'] ?? '')
            || mb_strlen($ingredientCommonIn, 'UTF-8') > 255) {
            $ingredientErrors['common_in'] = 'Use no more than 255 characters.';
        }

        if (!$ingredientErrors) {
            $ingredientTransactionStarted = false;
            try {
                $conn->begin_transaction();
                $ingredientTransactionStarted = true;
                if ($ingredientEditing) {
                    $stmt = CatalogQueries::prepareIngredients3($conn);
                    $stmt->bind_param('i', $ingredientId);
                    $stmt->execute();
                    $ingredientExists = $stmt->get_result()->num_rows === 1;
                    $stmt->close();
                    if (!$ingredientExists) {
                        throw new DomainException('This ingredient no longer exists. Refresh the list.');
                    }
                    $stmt = CatalogQueries::prepareIngredients4($conn);
                    $stmt->bind_param('sssi', $ingredientName, $ingredientDescription, $ingredientCommonIn, $ingredientId);
                    $stmt->execute();
                    $recordId = (string) $ingredientId;
                    $stmt->close();
                } else {
                    $stmt = CatalogQueries::prepareIngredients5($conn);
                    $stmt->bind_param('sss', $ingredientName, $ingredientDescription, $ingredientCommonIn);
                    $stmt->execute();
                    $recordId = (string) $conn->insert_id;
                    $stmt->close();
                }

                $auditAction = $ingredientEditing ? 'UPDATE' : 'CREATE';
                $auditDescription = ($ingredientEditing ? 'Updated' : 'Added') . ' ingredient "' . $ingredientName . '".';
                $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
                $stmt = CatalogQueries::prepareAuditLogs6($conn);
                $stmt->bind_param('issss', $adminId, $auditAction, $recordId, $auditDescription, $ipAddress);
                $stmt->execute();
                $stmt->close();
                $conn->commit();
                $ingredientTransactionStarted = false;

                $_SESSION['ingredient_success'] = $ingredientEditing
                    ? 'Ingredient updated successfully.' : 'Ingredient added successfully.';
                header('Location: ' . BASE_URL . '/admin/ingredients/ingredients.php', true, 303);
                exit;
            } catch (Throwable $error) {
                if ($ingredientTransactionStarted) {
                    $conn->rollback();
                }
                if ($error instanceof mysqli_sql_exception && $error->getCode() === 1062) {
                    $ingredientErrors['ingredient_name'] = 'An ingredient with this name already exists.';
                } elseif ($error instanceof DomainException) {
                    http_response_code(404);
                    $ingredientFormError = $error->getMessage();
                } else {
                    error_log('Save Ingredient Error: ' . $error->getMessage());
                    $ingredientFormError = 'Unable to save this ingredient. Please try again.';
                }
            }
        }
    }
}

$ingredients = CatalogQueries::queryIngredients($conn)->fetch_all(MYSQLI_ASSOC);
$totalIngredients = count($ingredients);
$ingredientModalOpen = (bool) ($ingredientErrors || $ingredientFormError);
?>
<?php
require PROJECT_ROOT . '/app/Views/admin/ingredients/ingredients.php';
