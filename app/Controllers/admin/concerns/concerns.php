<?php
require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

$pageTitle = 'Skin Concerns';

function concernEscape(?string $value): string
{
    return pvHtml($value ?? '', ENT_QUOTES, 'UTF-8');
}

$adminId = (int) ($_SESSION['user_id'] ?? 0);
$stmt = CatalogQueries::prepareUsers3($conn);
$stmt->bind_param('i', $adminId);
$stmt->execute();
$concernAdminAllowed = $stmt->get_result()->num_rows === 1;
$stmt->close();

if (!$concernAdminAllowed) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

header('Cache-Control: no-store');
if (empty($_SESSION['csrf_concern'])) {
    $_SESSION['csrf_concern'] = bin2hex(random_bytes(32));
}

$concernErrors = [];
$concernFormError = '';
$concernName = '';
$concernDescription = '';
$concernId = 0;
$concernEditing = false;
$concernSuccess = $_SESSION['concern_success'] ?? '';
unset($_SESSION['concern_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $concernName = is_string($_POST['concern_name'] ?? null)
        ? trim($_POST['concern_name']) : '';
    $concernDescription = is_string($_POST['description'] ?? null)
        ? trim($_POST['description']) : '';
    $token = $_POST['csrf_token'] ?? null;
    $concernAction = $_POST['concern_action'] ?? 'create';
    $concernEditing = $concernAction === 'update';
    $submittedConcernId = $_POST['concern_id'] ?? '';
    if ($concernEditing) {
        $concernId = is_string($submittedConcernId)
            ? (filter_var($submittedConcernId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0)
            : 0;
    }

    if (!is_string($token) || !hash_equals($_SESSION['csrf_concern'], $token)) {
        http_response_code(403);
        $concernFormError = 'Your session has expired. Refresh the page and try again.';
    } elseif (!in_array($concernAction, ['create', 'update'], true)
        || ($concernEditing && !$concernId)
        || (!$concernEditing && $submittedConcernId !== '')) {
        http_response_code(400);
        $concernFormError = 'Invalid concern. Close this form and select the concern again.';
    } else {
        if ($concernName === '') {
            $concernErrors['concern_name'] = 'Please enter a concern name.';
        } elseif (mb_strlen($concernName, 'UTF-8') > 100) {
            $concernErrors['concern_name'] = 'Use no more than 100 characters.';
        }
        if (!is_string($_POST['description'] ?? '')
            || mb_strlen($concernDescription, 'UTF-8') > 5000) {
            $concernErrors['description'] = 'Use no more than 5,000 characters.';
        }

        if (!$concernErrors) {
            $concernTransactionStarted = false;
            try {
                $conn->begin_transaction();
                $concernTransactionStarted = true;
                if ($concernEditing) {
                    $stmt = CatalogQueries::prepareSkinConcerns($conn);
                    $stmt->bind_param('i', $concernId);
                    $stmt->execute();
                    $concernExists = $stmt->get_result()->num_rows === 1;
                    $stmt->close();
                    if (!$concernExists) {
                        throw new DomainException('This concern no longer exists. Refresh the list.');
                    }
                    $stmt = CatalogQueries::prepareSkinConcerns2($conn);
                    $stmt->bind_param('ssi', $concernName, $concernDescription, $concernId);
                    $stmt->execute();
                    $recordId = (string) $concernId;
                    $stmt->close();
                } else {
                    $stmt = CatalogQueries::prepareSkinConcerns3($conn);
                    $stmt->bind_param('ss', $concernName, $concernDescription);
                    $stmt->execute();
                    $recordId = (string) $conn->insert_id;
                    $stmt->close();
                }

                $auditAction = $concernEditing ? 'UPDATE' : 'CREATE';
                $auditDescription = ($concernEditing ? 'Updated' : 'Added') . ' concern "' . $concernName . '".';
                $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
                $stmt = CatalogQueries::prepareAuditLogs3($conn);
                $stmt->bind_param('issss', $adminId, $auditAction, $recordId, $auditDescription, $ipAddress);
                $stmt->execute();
                $stmt->close();
                $conn->commit();
                $concernTransactionStarted = false;

                $_SESSION['concern_success'] = $concernEditing
                    ? 'Skin concern updated successfully.' : 'Skin concern added successfully.';
                header('Location: ' . BASE_URL . '/admin/concerns/concerns.php', true, 303);
                exit;
            } catch (Throwable $error) {
                if ($concernTransactionStarted) {
                    $conn->rollback();
                }
                if ($error instanceof mysqli_sql_exception && $error->getCode() === 1062) {
                    $concernErrors['concern_name'] = 'A concern with this name already exists.';
                } elseif ($error instanceof DomainException) {
                    http_response_code(404);
                    $concernFormError = $error->getMessage();
                } else {
                    error_log('Save Concern Error: ' . $error->getMessage());
                    $concernFormError = 'Unable to save this concern. Please try again.';
                }
            }
        }
    }
}

$skinConcerns = CatalogQueries::querySkinConcerns($conn)->fetch_all(MYSQLI_ASSOC);
$totalConcerns = count($skinConcerns);
$concernModalOpen = (bool) ($concernErrors || $concernFormError);
?>
<?php
require PROJECT_ROOT . '/app/Views/admin/concerns/concerns.php';
