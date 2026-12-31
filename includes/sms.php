<?php
// includes/sms.php - DLT SMS & OTP Integration for Online Education (Oedu.in)
// Using OfferPlant / morg.in SMS Gateway as in advocateindex

if (!defined('SMS_AUTH_KEY')) {
    define('SMS_AUTH_KEY', 'b0e99bea1fa7d15e27e1c5fd8e3c868');
}
if (!defined('SMS_SENDER_ID')) {
    define('SMS_SENDER_ID', 'OEDUIN');
}
if (!defined('SMS_OTP_TEMPLATE_ID')) {
    define('SMS_OTP_TEMPLATE_ID', '1277179178303893981');
}
if (!defined('SMS_PROFILE_TEMPLATE_ID')) {
    define('SMS_PROFILE_TEMPLATE_ID', '1277179424892647135');
}

/**
 * Fetch a DLT template row from `sms_templates` if available, else return null.
 */
function getOeduDbSmsTemplate(string $templateKey): ?array {
    global $pdo;
    if (!isset($pdo) || !($pdo instanceof PDO)) {
        return null;
    }
    try {
        $stmt = $pdo->prepare("SELECT * FROM sms_templates WHERE template_key = :k AND is_active = 1 LIMIT 1");
        $stmt->execute([':k' => $templateKey]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

/**
 * Replace sequential {#alphanumeric#} DLT placeholders with sanitized values.
 */
function renderOeduDltTemplate(string $templateBody, array $vars): string {
    $result = $templateBody;
    foreach ($vars as $val) {
        $cleanVal = preg_replace('/[^a-zA-Z0-9 .,:\/\-]/', '', (string)$val);
        $pos = strpos($result, '{#alphanumeric#}');
        if ($pos !== false) {
            $result = substr_replace($result, $cleanVal, $pos, strlen('{#alphanumeric#}'));
        }
    }
    return $result;
}

/**
 * Format DLT approved OTP message for OEDUIN (Template: 1277179178303893981)
 */
function formatOeduOtpMessage(string $recipientName, string $otp): string {
    $cleanName = preg_replace('/[^a-zA-Z0-9 ]/', '', $recipientName) ?: 'Student';
    $tpl = getOeduDbSmsTemplate('otp');
    if ($tpl && !empty($tpl['body'])) {
        return renderOeduDltTemplate($tpl['body'], [$cleanName, $otp]);
    }
    return "Dear {$cleanName}, \n Your OTP / EVC / Password is {$otp} \n \n Regards\n OEDUIN\n OfferPlant";
}

/**
 * Format DLT approved Profile Status message for OEDUIN (Template: 1277179424892647135)
 */
function formatOeduProfileMessage(string $recipientName, string $status): string {
    $cleanName = preg_replace('/[^a-zA-Z0-9 ]/', '', $recipientName) ?: 'Student';
    $cleanStatus = preg_replace('/[^a-zA-Z0-9 .,:\/\-]/', '', $status) ?: 'ACTIVE';
    $tpl = getOeduDbSmsTemplate('profile');
    if ($tpl && !empty($tpl['body'])) {
        return renderOeduDltTemplate($tpl['body'], [$cleanName, $cleanStatus]);
    }
    return "Dear {$cleanName},\nYour profile is {$cleanStatus} \nVisit https://oedu.in\n\nRegards\nOEDUIN\nOfferPlant";
}

/**
 * Normalize and validate an Indian 10-digit mobile number (starts with 6-9).
 * Returns the 10-digit number if valid, or null if invalid.
 */
function normalizeIndianMobile(string $phone): ?string {
    $digits = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
        $digits = substr($digits, 2);
    } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
        $digits = substr($digits, 1);
    }
    return preg_match('/^[6-9][0-9]{9}$/', $digits) ? $digits : null;
}

/**
 * Dispatch a formatted DLT SMS via morg.in / OfferPlant Gateway.
 */
function dispatchOeduSms(string $phone, string $message, string $logLabel, array $extra = []): array {
    $cleanPhone = normalizeIndianMobile($phone);
    if ($cleanPhone === null) {
        return array_merge([
            'status' => 'error',
            'msg'    => 'Invalid Indian mobile number (must be 10 digits starting with 6-9).'
        ], $extra);
    }

    $payload = [
        'smsContent'     => $message,
        'groupId'        => '',
        'routeId'        => 1,
        'mobileNumbers'  => $cleanPhone,
        'senderId'       => SMS_SENDER_ID,
        'signature'      => '',
        'smsContentType' => 'english'
    ];

    $logEntry = "[" . date('Y-m-d H:i:s') . "] Attempt to {$cleanPhone} ({$logLabel}):\n" . $message . "\n";

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL            => "http://msg.morg.in/rest/services/sendSMS/sendGroupSms?AUTH_KEY=" . SMS_AUTH_KEY,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING       => "",
        CURLOPT_MAXREDIRS      => 5,
        CURLOPT_TIMEOUT        => 12,
        CURLOPT_CUSTOMREQUEST  => "POST",
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => [
            "Cache-Control: no-cache",
            "Content-Type: application/json"
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        $result = array_merge(['status' => 'error', 'msg' => $err], $extra);
        $logEntry .= "Gateway Error: {$err}\n---\n";
    } else {
        $result = array_merge(['status' => 'success', 'response' => $response], $extra);
        $logEntry .= "Gateway Response: {$response}\n---\n";
    }

    @file_put_contents(__DIR__ . '/../sms_log.txt', $logEntry, FILE_APPEND);

    return $result;
}

/**
 * Dispatch OTP SMS via morg.in / OfferPlant Gateway (Template: 1277179178303893981)
 */
function sendOeduOtp(string $phone, string $recipientName, string $otp): array {
    $message = formatOeduOtpMessage($recipientName, $otp);
    return dispatchOeduSms($phone, $message, "OTP: {$otp}", ['otp' => $otp]);
}

/**
 * Dispatch Profile Status SMS via morg.in / OfferPlant Gateway (Template: 1277179424892647135)
 */
function sendOeduProfileSms(string $phone, string $recipientName, string $status = 'Created'): array {
    $message = formatOeduProfileMessage($recipientName, $status);
    return dispatchOeduSms($phone, $message, "Profile: {$status}", ['profile_status' => $status]);
}
