<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Initialize response
$response = ['success' => false, 'message' => ''];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.php');
    exit;
}

// Spam protection - honeypot field
if (!empty($_POST['website'])) {
    header('Location: ../contact.php');
    exit;
}

// Validate and sanitize form data
$errors = [];
$data = [];

// Required fields
$required_fields = [
    'first_name' => 'First Name',
    'last_name' => 'Last Name',
    'email' => 'Email Address',
    'subject' => 'Subject',
    'message' => 'Message'
];

foreach ($required_fields as $field => $label) {
    if (empty($_POST[$field])) {
        $errors[] = "$label is required.";
    } else {
        $data[$field] = sanitize_input($_POST[$field]);
    }
}

// Validate email
if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

// Optional fields
$optional_fields = ['phone', 'company', 'timeline'];

foreach ($optional_fields as $field) {
    $data[$field] = isset($_POST[$field]) ? sanitize_input($_POST[$field]) : '';
}

// If there are errors, redirect back with error
if (!empty($errors)) {
    $_SESSION['contact_errors'] = $errors;
    $_SESSION['contact_data'] = $_POST;
    header('Location: ../contact.php');
    exit;
}

// Save to CSV file
$csv_file = '../data/contacts.csv';
$csv_dir = dirname($csv_file);

// Create data directory if it doesn't exist
if (!file_exists($csv_dir)) {
    mkdir($csv_dir, 0755, true);
}

// CSV headers
$csv_headers = [
    'timestamp', 'first_name', 'last_name', 'email', 'phone', 'company', 
    'subject', 'message', 'timeline'
];

// Create CSV file with headers if it doesn't exist
if (!file_exists($csv_file)) {
    $fp = fopen($csv_file, 'w');
    fputcsv($fp, $csv_headers);
    fclose($fp);
}

// Prepare data for CSV
$csv_data = [
    date('Y-m-d H:i:s'),
    $data['first_name'],
    $data['last_name'],
    $data['email'],
    $data['phone'],
    $data['company'],
    $data['subject'],
    $data['message'],
    $data['timeline']
];

// Save to CSV
$fp = fopen($csv_file, 'a');
fputcsv($fp, $csv_data);
fclose($fp);

// Send notification email
$subject_line = 'New Contact Form Submission - ' . $data['subject'];
$message_body = "New contact form submission from {$data['first_name']} {$data['last_name']}\n\n";
$message_body .= "Name: {$data['first_name']} {$data['last_name']}\n";
$message_body .= "Email: {$data['email']}\n";
$message_body .= "Phone: {$data['phone']}\n";
$message_body .= "Company: {$data['company']}\n";
$message_body .= "Subject: {$data['subject']}\n";
$message_body .= "Timeline: {$data['timeline']}\n\n";
$message_body .= "Message:\n" . $data['message'] . "\n\n";
$message_body .= "Submitted: " . date('Y-m-d H:i:s');

$headers = "From: " . SITE_EMAIL . "\r\n";
$headers .= "Reply-To: {$data['email']}\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

send_email(CONTACT_EMAIL, $subject_line, $message_body, $headers);

// Send confirmation email to user
$user_subject = 'Thank you for contacting AIMPact';
$user_message = "Hi {$data['first_name']},\n\n";
$user_message .= "Thank you for reaching out to us! We've received your message about: {$data['subject']}\n\n";
$user_message .= "Here's what happens next:\n\n";

// Customize response based on subject
switch($data['subject']) {
    case 'ai-assessment':
        $user_message .= "Since you're interested in our AI Readiness Assessment, we'll send you a calendar link to schedule your complimentary 30-minute evaluation within 24 hours.\n\n";
        break;
    case 'strategy-consultation':
        $user_message .= "We'll review your message and prepare some initial thoughts about your AI strategy needs. Expect to hear from us within 4 business hours.\n\n";
        break;
    case 'implementation-support':
        $user_message .= "We'll analyze your implementation requirements and prepare a customized approach. You'll hear from us within 4 business hours.\n\n";
        break;
    default:
        $user_message .= "We'll review your message and get back to you within 4 business hours with next steps.\n\n";
}

$user_message .= "In the meantime, you might find these resources helpful:\n";
$user_message .= "• Free AI Strategy Guide: " . SITE_URL . "/resources\n";
$user_message .= "• Common AI Mistakes Report: " . SITE_URL . "/resources\n";
$user_message .= "• Our latest insights: " . SITE_URL . "/blog\n\n";

$user_message .= "Questions? Just reply to this email.\n\n";
$user_message .= "Best regards,\n";
$user_message .= "The AIMPact Team\n";
$user_message .= SITE_URL;

$user_headers = "From: " . SITE_EMAIL . "\r\n";
$user_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

send_email($data['email'], $user_subject, $user_message, $user_headers);

// Set success message and redirect
$_SESSION['contact_success'] = true;
header('Location: ../contact-thank-you.php');
exit;
?>