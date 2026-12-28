<?php
declare(strict_types=1);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed.'); }
$name = trim($_POST['Complete_Name'] ?? '');
$email = trim($_POST['Email_Address'] ?? '');
$phone = trim($_POST['Phone_No'] ?? '');
$service = trim($_POST['service'] ?? '');
$budget = trim($_POST['budget'] ?? '');
$message = trim($_POST['message'] ?? '');
if ($name === '' || $email === '' || $phone === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email)) {
  http_response_code(400); exit('Please provide a valid name, email and phone number.');
}
$to = 'sellerspilot@gmail.com';
$subject = 'New Sellers Pilot website enquiry';
$escape = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$body = '<h2>New Sellers Pilot enquiry</h2><p><b>Name:</b> '.$escape($name).'</p><p><b>Email:</b> '.$escape($email).'</p><p><b>Phone:</b> '.$escape($phone).'</p><p><b>Service:</b> '.$escape($service).'</p><p><b>Budget:</b> '.$escape($budget).'</p><p><b>Message:</b><br>'.nl2br($escape($message)).'</p>';
// Set this to a valid mailbox on your hosting domain for reliable delivery.
$fromEmail = 'no-reply@YOUR-DOMAIN.com';
$headers = "MIME-Version: 1.0\r\nContent-Type: text/html; charset=UTF-8\r\nFrom: Sellers Pilot Website <".$fromEmail.">\r\nReply-To: ".$email."\r\n";
if (mail($to, $subject, $body, $headers)) {
  header('Location: index.html?enquiry=sent#contact'); exit;
}
http_response_code(500); echo 'Your message could not be sent. Please email sellerspilot@gmail.com directly.';
?>