
<?php
// includes/policy_confirmation.php

if (
    !isset($policyType) ||
    !in_array($policyType, ['terms', 'privacy'], true)
) {
    throw new LogicException('Invalid policy type.');
}

$policyName = $policyType === 'terms'
    ? 'Terms and Conditions'
    : 'Privacy Policy';

$statement = $policyType === 'terms'
    ? 'I have read and agree to the Terms and Conditions.'
    : 'I have read and acknowledge the Privacy Policy.';

$confirmed = !empty(
    $_SESSION['policy_confirmation'][$policyType]
);

$policyUrl = htmlspecialchars(
    BASE_URL . '/actions/auth/policy_confirm.php',
    ENT_QUOTES,
    'UTF-8'
);
?>
<?php
require PROJECT_ROOT . '/app/Views/partials/policy_confirmation.php';
