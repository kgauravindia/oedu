<?php
// includes/captcha.php — Lightweight Session Math CAPTCHA for Enquiry & Contact Forms

/**
 * Ensure an active session and return the current math CAPTCHA question string.
 */
function getEnquiryCaptchaQuestion(): string {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['oedu_captcha_q']) || !isset($_SESSION['oedu_captcha_ans'])) {
        $a = random_int(1, 9);
        $b = random_int(1, 9);
        $_SESSION['oedu_captcha_q'] = "{$a} + {$b}";
        $_SESSION['oedu_captcha_ans'] = $a + $b;
    }
    return (string)$_SESSION['oedu_captcha_q'];
}

/**
 * Verify submitted CAPTCHA answer and rotate the challenge to prevent replay.
 */
function verifyEnquiryCaptcha(string $submitted): bool {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $trimmed = trim($submitted);
    $expected = $_SESSION['oedu_captcha_ans'] ?? null;

    // Rotate challenge immediately
    unset($_SESSION['oedu_captcha_q'], $_SESSION['oedu_captcha_ans']);

    if ($expected === null || $trimmed === '' || !is_numeric($trimmed)) {
        return false;
    }
    return (int)$trimmed === (int)$expected;
}

/**
 * Render a clean, compact math CAPTCHA field for enquiry forms.
 */
function renderEnquiryCaptchaField(): string {
    $q = htmlspecialchars(getEnquiryCaptchaQuestion());
    return '
    <div style="background: #F8FAFC; border: 1.5px solid #CBD5E1; border-radius: 6px; padding: 10px 12px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
        <label style="font-size: 0.78rem; font-weight: 800; color: #111827; margin: 0;">
            Security Check: What is <span style="color: var(--orange-dark, #EA580C); font-size: 0.9rem;">' . $q . '</span> ? *
        </label>
        <input type="number" name="captcha_answer" inputmode="numeric" required placeholder="Answer" style="width: 96px; height: 36px; padding: 6px 10px; border: 1.5px solid #CBD5E1; border-radius: 6px; font-family: inherit; font-size: 0.88rem; background: #FFF; text-align: center; font-weight: 700;">
    </div>';
}
