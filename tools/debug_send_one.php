<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

echo "Finding oldest pending email...\n";
$res = $conn->query("SELECT * FROM email_queue WHERE status = 'pending' ORDER BY created_at ASC LIMIT 1");
if (!$res || $res->num_rows === 0) {
    echo "No pending emails found.\n";
    exit(0);
}

$email = $res->fetch_assoc();
echo "Will attempt to send queue id={$email['id']} to={$email['to_email']} attempts={$email['attempts']}\n";

// Try to send with verbose PHPMailer debug to stdout
$vendor = __DIR__ . '/../vendor/autoload.php';
echo "Checking vendor autoload: $vendor -> ".(file_exists($vendor)?'FOUND':'MISSING')."\n";
require_once $vendor;

echo "PHPMailer class_exists: " . (class_exists('PHPMailer\\PHPMailer\\PHPMailer') ? 'yes' : 'no') . "\n";

$mail = new PHPMailer\PHPMailer\PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = SMTP_PORT;
    $mail->Timeout = 30;

    // surface debug
    $mail->SMTPDebug = 2;
    $mail->Debugoutput = function($str, $level) { echo $str; };

    $mail->setFrom(FROM_EMAIL, FROM_NAME);
    $mail->addAddress($email['to_email']);
    $mail->isHTML(true);
    $mail->Subject = $email['subject'];
    $mail->Body = $email['body'];

    echo "Starting send...\n";
    $sent = $mail->send();
    echo "send() returned: ".($sent? 'true' : 'false')."\n";

    if ($sent) {
        $conn->query("UPDATE email_queue SET status = 'sent', sent_at = NOW(), error_message = NULL WHERE id = " . intval($email['id']));
        logEmail($email['to_email'], $email['subject'], 'sent', 'PHPMailer-debug');
        echo "Marked sent in DB.\n";
    } else {
        $conn->query("UPDATE email_queue SET attempts = attempts + 1 WHERE id = " . intval($email['id']));
        logEmail($email['to_email'], $email['subject'], 'failed', 'PHPMailer-debug-failed');
        echo "Marked attempt incremented.\n";
    }
} catch (Exception $e) {
    echo "Exception while sending: " . $e->getMessage() . "\n";
    $conn->query("UPDATE email_queue SET attempts = attempts + 1, error_message = 'exception: " . $conn->real_escape_string($e->getMessage()) . "' WHERE id = " . intval($email['id']));
    logEmail($email['to_email'], $email['subject'], 'failed', 'PHPMailer-exception');
}

echo "Done.\n";

$conn->close();

?>
