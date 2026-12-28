<?php
// Template inputs supplied by the controller or parent component.
/** @var mixed $loginUrl */
/** @var string $error */
/** @var mixed $remainingAttempts */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Verify Your Identity | PureVia</title>

    <link
        rel="stylesheet"
        href="<?= pvVerifyEsc(BASE_URL) ?>/assets/css/verify_2fa.css"
    >

    <script nonce="<?= pvScriptNonce() ?>"
        src="<?= pvVerifyEsc(BASE_URL) ?>/assets/js/verify_2fa.js"
        defer
    ></script>
</head>

<body class="pv-two-factor-page">

    <main class="pv-verify-layout">

        <section
            class="pv-verify-card"
            aria-labelledby="verifyTitle"
        >

            <a
                href="<?= pvVerifyEsc($loginUrl) ?>"
                class="pv-brand"
                aria-label="PureVia Home"
            >
                PureVia
            </a>

            <div class="pv-brand-divider"></div>

            <div class="pv-security-icon" aria-hidden="true">
                <svg
                    width="28"
                    height="28"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path
                        d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"
                    />
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </div>

            <p class="pv-verify-eyebrow">
                ACCOUNT SECURITY
            </p>

            <h1 id="verifyTitle" class="pv-verify-title">
                Verify Your Identity
            </h1>

            <p class="pv-verify-description">
                Enter the 6-digit verification code from
                your authenticator app to securely
                access your PureVia account.
            </p>

            <?php if ($error !== ''): ?>
                <div
                    class="pv-verify-alert"
                    role="alert"
                >
                    <?= pvVerifyEsc($error) ?>
                </div>
            <?php endif; ?>

            <form
                id="twoFactorForm"
                method="POST"
                action=""
                class="pv-verify-form"
                novalidate
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= pvVerifyEsc(
                        $_SESSION['csrf_token']
                    ) ?>"
                >

                <div class="pv-form-group">
                    <label for="verificationCode">
                        Verification Code
                    </label>

                    <input
                        type="text"
                        id="verificationCode"
                        name="verification_code"
                        class="pv-code-input"
                        placeholder="Enter verification code"
                        maxlength="10"
                        inputmode="text"
                        autocomplete="one-time-code"
                        autocapitalize="characters"
                        spellcheck="false"
                        aria-describedby="codeHelp codeError"
                        required
                        <?= $remainingAttempts === 0
                            ? 'disabled'
                            : '' ?>
                    >

                    <p id="codeHelp" class="pv-input-hint">
                        6-digit authenticator code or
                        10-character recovery code.
                    </p>

                    <p
                        id="codeError"
                        class="pv-input-error"
                        role="alert"
                        hidden
                    ></p>
                </div>

                <button
                    type="submit"
                    id="verifyButton"
                    class="pv-verify-button"
                    <?= $remainingAttempts === 0
                        ? 'disabled'
                        : '' ?>
                >
                    Verify &amp; Continue
                    <span aria-hidden="true">→</span>
                </button>

            </form>

            <div class="pv-security-note">
                <span class="pv-security-note-icon"
                      aria-hidden="true">✦</span>

                <p>
                    Your security matters to us.
                    Never share your verification
                    or recovery codes with anyone.
                </p>
            </div>

            <div class="pv-card-footer">
                <a
                    href="<?= pvVerifyEsc($loginUrl) ?>"
                    class="pv-back-link"
                >
                    ← Back to Login
                </a>
            </div>

        </section>

        <p class="pv-page-footer">
            PUREVIA &nbsp;·&nbsp; SKINCARE MADE PERSONAL
        </p>

    </main>

</body>
</html>
