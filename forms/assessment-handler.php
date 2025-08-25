<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Initialize response
$response = ['success' => false, 'message' => ''];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../assessment.php');
    exit;
}

// Spam protection - honeypot field
if (!empty($_POST['website'])) {
    header('Location: ../assessment.php');
    exit;
}

// Validate and sanitize form data
$errors = [];
$data = [];

// Required fields
$required_fields = [
    'company_name' => 'Company Name',
    'industry' => 'Industry',
    'company_size' => 'Company Size',
    'first_name' => 'First Name',
    'last_name' => 'Last Name',
    'email' => 'Email Address',
    'job_title' => 'Job Title'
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
$optional_fields = [
    'revenue_range', 'phone', 'ai_experience', 'biggest_challenge', 
    'primary_goal', 'timeline', 'budget_range'
];

foreach ($optional_fields as $field) {
    $data[$field] = isset($_POST[$field]) ? sanitize_input($_POST[$field]) : '';
}

// If there are errors, redirect back with error
if (!empty($errors)) {
    $_SESSION['assessment_errors'] = $errors;
    $_SESSION['assessment_data'] = $_POST;
    header('Location: ../assessment.php');
    exit;
}

// Save to CSV file (simple storage for now)
$csv_file = '../data/assessments.csv';
$csv_dir = dirname($csv_file);

// Create data directory if it doesn't exist
if (!file_exists($csv_dir)) {
    mkdir($csv_dir, 0755, true);
}

// CSV headers
$csv_headers = [
    'timestamp', 'company_name', 'industry', 'company_size', 'revenue_range',
    'first_name', 'last_name', 'email', 'phone', 'job_title',
    'ai_experience', 'biggest_challenge', 'primary_goal', 'timeline', 'budget_range'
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
    $data['company_name'],
    $data['industry'],
    $data['company_size'],
    $data['revenue_range'],
    $data['first_name'],
    $data['last_name'],
    $data['email'],
    $data['phone'],
    $data['job_title'],
    $data['ai_experience'],
    $data['biggest_challenge'],
    $data['primary_goal'],
    $data['timeline'],
    $data['budget_range']
];

// Save to CSV
$fp = fopen($csv_file, 'a');
fputcsv($fp, $csv_data);
fclose($fp);

// Send notification email
$subject = 'New AI Readiness Assessment Submission';
$message = "New AI Readiness Assessment from {$data['first_name']} {$data['last_name']}\n\n";
$message .= "Company: {$data['company_name']}\n";
$message .= "Industry: {$data['industry']}\n";
$message .= "Size: {$data['company_size']}\n";
$message .= "Email: {$data['email']}\n";
$message .= "Phone: {$data['phone']}\n";
$message .= "Title: {$data['job_title']}\n\n";
$message .= "AI Experience: {$data['ai_experience']}\n";
$message .= "Biggest Challenge: {$data['biggest_challenge']}\n";
$message .= "Primary Goal: {$data['primary_goal']}\n";
$message .= "Timeline: {$data['timeline']}\n";
$message .= "Budget Range: {$data['budget_range']}\n\n";
$message .= "Revenue Range: {$data['revenue_range']}\n";
$message .= "Submitted: " . date('Y-m-d H:i:s');

$headers = "From: " . SITE_EMAIL . "\r\n";
$headers .= "Reply-To: {$data['email']}\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

send_email(ASSESSMENT_EMAIL, $subject, $message, $headers);

// Send confirmation email to user
$user_subject = 'Your AI Readiness Assessment - Next Steps';
$user_message = "Hi {$data['first_name']},\n\n";
$user_message .= "Thank you for completing the AI Readiness Assessment for {$data['company_name']}!\n\n";
$user_message .= "Here's what happens next:\n\n";
$user_message .= "1. We'll review your responses and prepare your personalized AI readiness score\n";
$user_message .= "2. You'll receive a calendar link to schedule your 30-minute strategy call within 24 hours\n";
$user_message .= "3. During our call, we'll discuss your results and provide specific recommendations for your business\n\n";
$user_message .= "In the meantime, feel free to download our free guide: 'AI for SMBs - The Ultimate Strategic Guide' at " . SITE_URL . "\n\n";
$user_message .= "Questions? Just reply to this email.\n\n";
$user_message .= "Best regards,\n";
$user_message .= "The AIMPact Team\n";
$user_message .= SITE_URL;

$user_headers = "From: " . SITE_EMAIL . "\r\n";
$user_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

send_email($data['email'], $user_subject, $user_message, $user_headers);

// Set success message and redirect
$_SESSION['assessment_success'] = true;
header('Location: ../assessment-thank-you.php');
exit;
?>