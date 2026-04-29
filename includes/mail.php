<?php
// Email System with PHPMailer + Fallback to PHP mail()
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

function sendEmailViaMailer($to, $subject, $body) {
    try {
        // Try PHPMailer first if available
        if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            $mail = new PHPMailer\PHPMailer\PHPMailer();
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USER;
            $mail->Password = SMTP_PASS;
            
            // Gmail optimization
            if (SMTP_HOST === 'smtp.gmail.com') {
                $mail->SMTPSecure = (SMTP_PORT == 465) ? PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS : PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            }
            
            $mail->Port = SMTP_PORT;
            $mail->Timeout = 5; // Reduced timeout for real-time responsiveness
            
            // Disable SSL verification for development/misconfigured servers
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            
            $mail->setFrom(FROM_EMAIL, FROM_NAME);
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->CharSet = 'UTF-8';
            
            // If SMTP_PASS is empty but OAuth credentials exist, attempt XOAUTH2
            if (empty(SMTP_PASS) && defined('GOOGLE_CLIENT_ID') && GOOGLE_CLIENT_ID && defined('GOOGLE_CLIENT_SECRET') && GOOGLE_CLIENT_SECRET && defined('GOOGLE_REFRESH_TOKEN') && GOOGLE_REFRESH_TOKEN) {
                try {
                    $provider = new League\OAuth2\Client\Provider\Google([
                        'clientId' => GOOGLE_CLIENT_ID,
                        'clientSecret' => GOOGLE_CLIENT_SECRET,
                    ]);

                    $mail->AuthType = 'XOAUTH2';
                    $oauth = new PHPMailer\PHPMailer\OAuth([
                        'provider' => $provider,
                        'clientId' => GOOGLE_CLIENT_ID,
                        'clientSecret' => GOOGLE_CLIENT_SECRET,
                        'refreshToken' => GOOGLE_REFRESH_TOKEN,
                        'userName' => SMTP_USER,
                    ]);

                    $mail->setOAuth($oauth);

                    if ($mail->send()) {
                        logEmail($to, $subject, 'sent', 'PHPMailer-Gmail-XOAUTH2');
                        return true;
                    }
                } catch (Exception $e) {
                    error_log('PHPMailer XOAUTH2 failed: ' . $e->getMessage());
                }
            }

            if ($mail->send()) {
                logEmail($to, $subject, 'sent', 'PHPMailer-Gmail');
                return true;
            } else {
                error_log('PHPMailer failed for ' . $to . ': ' . $mail->ErrorInfo);
                // Try fallback only if not a configuration error
                return sendEmailViaPhp($to, $subject, $body);
            }
        } else {
            error_log('PHPMailer class not found, using PHP mail() fallback');
            return sendEmailViaPhp($to, $subject, $body);
        }
    } catch (Exception $e) {
        error_log('PHPMailer Exception for ' . $to . ': ' . $e->getMessage());
        return sendEmailViaPhp($to, $subject, $body);
    }
}

// Fallback function using PHP's mail function
function sendEmailViaPhp($to, $subject, $body) {
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        ini_set('sendmail_from', FROM_EMAIL);
    }
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . FROM_NAME . " <" . FROM_EMAIL . ">\r\n";
    $headers .= "Reply-To: " . FROM_EMAIL . "\r\n";
    
    $result = @mail($to, $subject, $body, $headers);
    logEmail($to, $subject, $result ? 'sent' : 'failed', 'PHP-mail()');
    return $result;
}

// Log email activity
function logEmail($to, $subject, $status, $method) {
    global $conn;
    if (!$conn) return false;
    $to = $conn->real_escape_string(substr(trim($to), 0, 100));
    $subject = $conn->real_escape_string(substr(trim($subject), 0, 255));
    $method = $conn->real_escape_string(substr(trim($method), 0, 100));
    $sql = "INSERT INTO email_log (to_email, subject, status, method, timestamp) 
            VALUES ('$to', '$subject', '$status', '$method', NOW())";
    return $conn->query($sql);
}

// Queue email for sending with retry logic
function queueEmail($to, $subject, $body, $priority = 'normal') {
    global $conn;
    if (!$conn) return sendEmailViaMailer($to, $subject, $body);
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) return false;
    
    $to_db = $conn->real_escape_string(substr(trim($to), 0, 100));
    $subject_db = $conn->real_escape_string(substr(trim($subject), 0, 255));
    $body_db = $conn->real_escape_string($body);
    $priority_db = $conn->real_escape_string($priority);
    
    $sql = "INSERT INTO email_queue (to_email, subject, body, priority, status, created_at, attempts) 
            VALUES ('$to_db', '$subject_db', '$body_db', '$priority_db', 'pending', NOW(), 0)";
    
    if ($conn->query($sql)) {
        $queue_id = $conn->insert_id;
        // Real-time attempt: try sending immediately
        return sendQueuedEmail($queue_id, $to, $subject, $body);
    }
    return false;
}

// Send queued email with retries
function sendQueuedEmail($queue_id, $to, $subject, $body) {
    global $conn;
    
    if (!$conn) return false;
    
    $queue_id = intval($queue_id);
    $max_attempts = 3;
    
    $sql = "SELECT * FROM email_queue WHERE id = $queue_id";
    $result = $conn->query($sql);
    
    if (!$result || !($email = $result->fetch_assoc())) {
        return false;
    }
    
    if ($email['attempts'] >= $max_attempts) {
        // Mark permanently failed if attempts already reached max
        $conn->query("UPDATE email_queue SET status = 'failed', error_message = 'max attempts reached' WHERE id = $queue_id");
        return false;
    }

    if (sendEmailViaMailer($to, $subject, $body)) {
        $conn->query("UPDATE email_queue SET status = 'sent', sent_at = NOW(), error_message = NULL WHERE id = $queue_id");
        return true;
    } else {
        // Increment attempts and mark failed when max reached
        $attempts = $email['attempts'] + 1;
        if ($attempts >= $max_attempts) {
            $conn->query("UPDATE email_queue SET attempts = $attempts, status = 'failed', error_message = 'send failed after max attempts' WHERE id = $queue_id");
        } else {
            $conn->query("UPDATE email_queue SET attempts = $attempts WHERE id = $queue_id");
        }
        return false;
    }
}

// Process pending emails
function processPendingEmails() {
    global $conn;
    
    if (!$conn) return false;
    // First, mark any pending items that already reached max attempts as failed
    $max_attempts = 3;
    $conn->query("UPDATE email_queue SET status = 'failed', error_message = 'max attempts reached' WHERE status = 'pending' AND attempts >= $max_attempts");

    $sql = "SELECT * FROM email_queue WHERE status = 'pending' AND attempts < $max_attempts ORDER BY priority DESC, created_at ASC LIMIT 10";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        while ($email = $result->fetch_assoc()) {
            sendQueuedEmail($email['id'], $email['to_email'], $email['subject'], $email['body']);
        }
        return true;
    }
    return false;
}
?>


