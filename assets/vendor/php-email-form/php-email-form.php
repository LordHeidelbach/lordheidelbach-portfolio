<?php
require_once '../assets/vendor/php-email-form/php-email-form.php';

// Replace with your real receiving email address
$receiving_email_address = 'mth@lordheidelbach.dk';

// SMTP configuration
$smtp_host = mail.lordheidelbach.com;
$smtp_username = mth@lordheidelbach.com;
$smtp_password = E4VpoOJUW*!B;
$smtp_port = 465;

// Create a new PHP_Email_Form instance
$email = new PHP_Email_Form;
$email->smtp = array(
    'mail.lordheidelbach.com' => $smtp_host,
    'mth@lordheidelbach.com' => $smtp_username,
    'E4VpoOJUW*!B' => $smtp_password,
    '465' => $smtp_port,
);

// Set email parameters
$email->to = $receiving_email_address;
$email->from_name = $_POST['name'];
$email->from_email = $_POST['email'];
$email->subject = $_POST['subject'];

// Add message
$email->add_message($_POST['name'], 'From');
$email->add_message($_POST['email'], 'Email');
$email->add_message($_POST['message'], 'Message', 10);

// Send email
echo $email->send();
?>
Make sure you replace the $receiving_email_address, $smtp_username, and $smtp_password variables with your own email address and Gmail account credentials. Additionally, you may need to enable "less secure apps" in your Google account settings to allow this script to access your Gmail account.