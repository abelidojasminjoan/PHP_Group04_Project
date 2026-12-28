<?php
// Template inputs supplied by the controller or parent component.
/** @var mixed $url */
/** @var bool $tab */
/** @var string $success */
/** @var mixed $error */
/** @var bool $editing */
/** @var mixed $user */
/** @var mixed $maskedEmail */
/** @var mixed $csrf */
/** @var bool $photoUrl */
/** @var mixed $initials */
/** @var mixed $policy */
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Manage Account | PureVia</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/inventory.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/sidemenu.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/manage-account.css?v=<?= filemtime((PROJECT_ROOT . '/assets/css/manage-account.css')) ?>">
</head><body class="manage-account-page">
<?php require (PROJECT_ROOT . '/app/Controllers/partials/sidemenu.php'); ?>
<div class="admin-layout"><header class="admin-topbar"><p class="admin-topbar-title">Manage Account</p></header>
<main class="ma-main"><h1>Manage Account</h1>
<nav class="ma-tabs" aria-label="Manage account sections"><a href="<?= maEsc($url) ?>" <?= $tab==='profile'?'aria-current="page"':'' ?>>Personal Information</a><a href="<?= maEsc($url) ?>?tab=password" <?= $tab==='password'?'aria-current="page"':'' ?>>Change Password</a></nav>
<?php if ($success): ?><p class="ma-message ma-success" role="status"><?= maEsc($success) ?></p><?php endif; ?>
<?php if ($error): ?><p class="ma-message ma-error" role="alert"><?= maEsc($error) ?></p><?php endif; ?>
<?php if ($tab === 'profile'): ?>
<div class="ma-heading"><h2>Personal Information</h2><?php if (!$editing): ?><a class="ma-button ma-outline" href="<?= maEsc($url) ?>?edit=1">Edit</a><?php endif; ?></div>
<div class="ma-columns"><section class="ma-card ma-information" aria-label="Personal information">
<?php if (!$editing): ?>
<dl class="ma-details">
<div><dt>Full name</dt><dd><?= maEsc(trim($user['first_name'].' '.$user['last_name'])) ?></dd></div>
<div><dt>Email address</dt><dd><?= maEsc($maskedEmail) ?></dd></div>
<div><dt>Phone</dt><dd><?= maEsc($user['phone'] ?: 'Not provided') ?></dd></div>
<div><dt>Gender</dt><dd><?= maEsc($user['gender'] ?: 'Not provided') ?></dd></div>
<div><dt>Birth date</dt><dd><?= maEsc($user['birth_date'] ?: 'Not provided') ?></dd></div>
<div><dt>Member since</dt><dd><?= maEsc(date('Y-m-d',strtotime($user['created_at']))) ?></dd></div>
<div><dt>Account status</dt><dd><?= maEsc(ucfirst($user['status'])) ?></dd></div>
</dl>
<?php else: ?>
<form method="post" action="<?= maEsc($url) ?>?edit=1" class="ma-form">
<input type="hidden" name="csrf_token" value="<?= maEsc($csrf) ?>"><input type="hidden" name="account_action" value="profile">
<fieldset class="ma-name"><legend>Full Name</legend><div class="ma-name-inputs"><input name="first_name" aria-label="First name" autocomplete="given-name" value="<?= maValue('first_name') ?>" maxlength="100" required><input name="last_name" aria-label="Last name" autocomplete="family-name" value="<?= maValue('last_name') ?>" maxlength="100" required></div></fieldset>
<div class="ma-field"><label for="maEmail">Email Address</label><input id="maEmail" type="email" value="<?= maEsc($user['email']) ?>" readonly aria-describedby="maEmailHelp"><small id="maEmailHelp">Email cannot be changed</small></div>
<div class="ma-field"><label for="maPhone">Phone Number</label><input id="maPhone" name="phone" type="tel" autocomplete="tel" placeholder="+63 9XX XXX XXXX" value="<?= maValue('phone') ?>" maxlength="30"></div>
<div class="ma-field"><label for="maGender">Gender <span>(Optional)</span></label><select id="maGender" name="gender"><option value="">Select gender</option><?php foreach(['Female','Male','Non-binary','Prefer not to say'] as $gender): ?><option value="<?= maEsc($gender) ?>" <?= maValue('gender')===maEsc($gender)?'selected':'' ?>><?= maEsc($gender) ?></option><?php endforeach; ?></select></div>
<div class="ma-field"><label for="maBirth">Birth Date <span>(Optional)</span></label><input id="maBirth" name="birth_date" type="date" autocomplete="bday" min="1900-01-01" max="<?= date('Y-m-d') ?>" value="<?= maValue('birth_date') ?>"></div>
<div class="ma-actions"><button class="ma-button ma-primary" type="submit">Save Changes</button><a class="ma-cancel" href="<?= maEsc($url) ?>">Cancel</a></div>
</form>
<?php endif; ?></section>
<aside class="ma-card ma-photo"><p class="ma-eyebrow">Profile Photo</p><h3>Avatar</h3><p>Add a photo so your account<br>feels more personal.</p><div class="ma-avatar"><?php if ($photoUrl): ?><img src="<?= maEsc($photoUrl) ?>" alt="Your profile photo"><?php else: ?><?= maEsc($initials) ?><?php endif; ?></div>
<form method="post" action="<?= maEsc($url) ?>" enctype="multipart/form-data" class="ma-photo-form"><input type="hidden" name="csrf_token" value="<?= maEsc($csrf) ?>"><input type="hidden" name="account_action" value="photo"><input class="ma-file" id="maPhoto" type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" aria-label="Choose a profile photo" required><label class="ma-button ma-outline" for="maPhoto">Upload photo</label><p id="maPhotoName" aria-live="polite"></p><button type="submit" class="ma-button ma-primary" id="maPhotoSave" hidden>Save photo</button><small>JPG, PNG, or WebP. Maximum 5 MB.</small></form>
</aside></div>
<?php else: ?>
<div class="ma-heading"><h2>Change Password</h2></div><section class="ma-card ma-password">
<?php if (pureViaStaffNeedsPasswordChange($user)): ?><p class="ma-message ma-notice">You are using an initial team account password. Create a unique personal password to protect your account.</p><?php endif; ?>
<form method="post" action="<?= maEsc($url) ?>?tab=password" class="ma-form"><input type="hidden" name="csrf_token" value="<?= maEsc($csrf) ?>"><input type="hidden" name="account_action" value="password">
<div class="ma-field"><label for="maCurrent">Current Password</label><input id="maCurrent" name="current_password" type="password" autocomplete="current-password" required></div>

<!-- ==========================================
     NEW PASSWORD WITH LIVE REQUIREMENTS
     Uses the existing Admin password policy
========================================== -->

<div class="ma-field">

    <label for="maNew">
        New Password
    </label>

    <input
        id="maNew"
        name="new_password"
        type="password"
        autocomplete="new-password"
        minlength="<?= (int) $policy['password_min_length'] ?>"
        aria-describedby="maRequirements"
        required
    >

    <ul
        id="maRequirements"
        aria-label="New password requirements"
        aria-live="off"
    >

        <?php foreach (
            securityPasswordRequirements($policy)
            as $key => $requirement
        ): ?>

            <li
                class="ma-rule ma-rule-unmet"
                data-rule="<?= maEsc($key) ?>"
                data-minimum="<?=
                    (int) securityPasswordRuleMinimum(
                        $policy,
                        $key
                    )
                ?>"
            >

                <span
                    class="ma-rule-icon"
                    aria-hidden="true"
                >
                    &times;
                </span>

                <span class="ma-rule-text">
                    <?= maEsc($requirement) ?>
                </span>

            </li>

        <?php endforeach; ?>

        <li
            class="ma-rule ma-rule-unmet"
            data-rule="byte_limit"
            data-minimum="72"
        >
            <span
                class="ma-rule-icon"
                aria-hidden="true"
            >
                &times;
            </span>

            <span class="ma-rule-text">
                Maximum 72 bytes, with no null characters
            </span>
        </li>

    </ul>

</div>

<div class="ma-field"><label for="maConfirm">Confirm Password</label><input id="maConfirm" name="confirm_password" type="password" autocomplete="new-password" required></div>
<p class="ma-password-note">Changing your password signs out your other sessions. Your authenticator settings stay enabled.</p><div class="ma-actions"><button type="submit" class="ma-button ma-primary">Change Password</button><a class="ma-cancel" href="<?= maEsc($url) ?>">Cancel</a></div>
</form></section>
<?php endif; ?></main></div>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/sidemenu.js"></script><script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/manage-account.js"></script>
</body></html>
