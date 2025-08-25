<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Initialize response
$response = ['success' => false, 'message' => ''];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../ai-mistakes-guide.php');
    exit;
}

// Spam protection - honeypot field
if (!empty($_POST['website'])) {
    header('Location: ../ai-mistakes-guide.php');
    exit;
}

// Validate and sanitize form data
$errors = [];
$data = [];

// Required fields
$required_fields = [
    'name' => 'Full Name',
    'email' => 'Email Address',
    'company' => 'Company Name',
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
    $errors[] = 'Please enter a valid business email address.';
}

// Optional fields
$optional_fields = ['company_size'];

foreach ($optional_fields as $field) {
    $data[$field] = isset($_POST[$field]) ? sanitize_input($_POST[$field]) : '';
}

// Get resource type
$resource = sanitize_input($_POST['resource'] ?? 'unknown');

// If there are errors, redirect back with error
if (!empty($errors)) {
    $_SESSION['lead_magnet_errors'] = $errors;
    $_SESSION['lead_magnet_data'] = $_POST;
    header('Location: ../ai-mistakes-guide.php');
    exit;
}

// Generate unique access token
$access_token = bin2hex(random_bytes(32));

// Save to CSV file
$csv_file = '../data/lead-magnets.csv';
$csv_dir = dirname($csv_file);

// Create data directory if it doesn't exist
if (!file_exists($csv_dir)) {
    mkdir($csv_dir, 0755, true);
}

// CSV headers
$csv_headers = [
    'timestamp', 'access_token', 'name', 'email', 'company', 'job_title', 'company_size', 
    'resource', 'ip_address', 'user_agent'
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
    $access_token,
    $data['name'],
    $data['email'],
    $data['company'],
    $data['job_title'],
    $data['company_size'],
    $resource,
    $_SERVER['REMOTE_ADDR'] ?? '',
    $_SERVER['HTTP_USER_AGENT'] ?? ''
];

// Save to CSV
$fp = fopen($csv_file, 'a');
fputcsv($fp, $csv_data);
fclose($fp);

// Send lead notification email
sendLeadMagnetNotification($data, $resource, $access_token);

// Send resource email to user
sendResourceEmail($data, $resource, $access_token);

// Set success and redirect to content page
$_SESSION['lead_magnet_success'] = true;
$_SESSION['access_token'] = $access_token;
header('Location: ../ai-mistakes-content.php?token=' . $access_token);
exit;

function sendLeadMagnetNotification($data, $resource, $token) {
    $subject = "📥 New Lead Magnet Download - {$data['company']} ({$resource})";
    
    $message = "NEW LEAD MAGNET DOWNLOAD\n\n";
    $message .= "=== LEAD INFORMATION ===\n";
    $message .= "Name: {$data['name']}\n";
    $message .= "Email: {$data['email']}\n";
    $message .= "Company: {$data['company']}\n";
    $message .= "Job Title: {$data['job_title']}\n";
    $message .= "Company Size: " . ($data['company_size'] ?: 'Not provided') . "\n";
    $message .= "Resource: " . ucwords(str_replace('-', ' ', $resource)) . "\n\n";
    
    $message .= "=== ENGAGEMENT DATA ===\n";
    $message .= "Download Time: " . date('Y-m-d H:i:s') . "\n";
    $message .= "Access Token: {$token}\n";
    $message .= "Content URL: " . SITE_URL . "/ai-mistakes-content.php?token={$token}\n\n";
    
    $message .= "=== FOLLOW-UP SUGGESTIONS ===\n";
    
    // Personalized follow-up based on job title
    switch(strtolower($data['job_title'])) {
        case 'ceo/founder':
            $message .= "HIGH PRIORITY: CEO-level lead, focus on strategic ROI and competitive advantage\n";
            $message .= "Recommended approach: Schedule strategy call within 24-48 hours\n";
            break;
        case 'cto/technology leader':
            $message .= "TECHNICAL FOCUS: Emphasize enterprise frameworks and implementation methodology\n";
            $message .= "Recommended approach: Offer technical deep-dive and architecture consultation\n";
            break;
        case 'operations manager':
            $message .= "PROCESS FOCUS: Highlight operational efficiency and change management\n";
            $message .= "Recommended approach: Discuss specific operational use cases and ROI\n";
            break;
        default:
            $message .= "MEDIUM PRIORITY: Standard follow-up sequence\n";
            $message .= "Recommended approach: Nurture with additional resources then consultation offer\n";
    }
    
    $message .= "\n=== NEXT ACTIONS ===\n";
    $message .= "1. Add to CRM with lead score: " . getLeadScore($data) . "/10\n";
    $message .= "2. Send personalized follow-up within 24-48 hours\n";
    $message .= "3. Offer free AI Readiness Assessment as next step\n";
    $message .= "4. Track engagement with content for follow-up timing\n";
    
    $headers = "From: " . SITE_EMAIL . "\r\n";
    $headers .= "Reply-To: {$data['email']}\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    send_email(CONTACT_EMAIL, $subject, $message, $headers);
}

function sendResourceEmail($data, $resource, $token) {
    $resource_name = getResourceName($resource);
    $subject = "Your Free Guide: {$resource_name}";
    
    $message = "Hi {$data['name']},\n\n";
    $message .= "Thank you for downloading \"{$resource_name}\"!\n\n";
    
    $message .= "=== ACCESS YOUR GUIDE ===\n";
    $message .= "You can read the complete guide online at:\n";
    $message .= SITE_URL . "/ai-mistakes-content.php?token={$token}\n\n";
    
    $message .= "This link is personalized for you and will remain active. You can bookmark it for future reference.\n\n";
    
    $message .= "=== WHAT'S INSIDE ===\n";
    $message .= "• The 5 critical mistakes costing SMBs $75K-$300K per failed project\n";
    $message .= "• Real case studies from companies like {$data['company']}\n";
    $message .= "• Ready-to-use prevention framework and 25-point checklist\n";
    $message .= "• Enterprise methodologies adapted for growing businesses\n";
    $message .= "• Cost-benefit calculator and ROI projections\n\n";
    
    $message .= "=== WHAT'S NEXT ===\n";
    $message .= "After reading the guide, you might want to:\n\n";
    $message .= "1. Take our free AI Readiness Assessment to see where {$data['company']} stands:\n";
    $message .= "   " . SITE_URL . "/assessment-interactive.php\n\n";
    $message .= "2. Schedule a complimentary AI Strategy Session to discuss your specific situation:\n";
    $message .= "   " . SITE_URL . "/contact.php\n\n";
    $message .= "3. Download our companion guide: \"AI Strategy Roadmap for Growing Businesses\"\n\n";
    
    $message .= "=== QUESTIONS? ===\n";
    $message .= "If you have any questions about implementing these frameworks at {$data['company']}, just reply to this email. I personally read and respond to every message.\n\n";
    
    $message .= "Best regards,\n";
    $message .= "Eric Menau\n";
    $message .= "AI Strategy Consultant\n";
    $message .= SITE_EMAIL . "\n";
    $message .= SITE_PHONE . "\n";
    $message .= SITE_URL . "\n\n";
    
    $message .= "P.S. The companies that implement these frameworks see 3-5x better AI success rates than those who \"wing it.\" Don't let {$data['company']} become another expensive case study.\n";
    
    $headers = "From: " . SITE_EMAIL . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    send_email($data['email'], $subject, $message, $headers);
}

function getResourceName($resource) {
    switch($resource) {
        case 'ai-mistakes':
            return '5 AI Mistakes Costing SMBs $100K+';
        case 'ai-guide':
            return 'AI Strategy Guide for SMBs';
        default:
            return 'AI Strategic Guide';
    }
}

function getLeadScore($data) {
    $score = 5; // Base score
    
    // Job title scoring
    switch(strtolower($data['job_title'])) {
        case 'ceo/founder':
            $score += 3;
            break;
        case 'cto/technology leader':
            $score += 2;
            break;
        case 'operations manager':
            $score += 2;
            break;
        case 'other executive':
            $score += 1;
            break;
    }
    
    // Company size scoring
    switch($data['company_size']) {
        case '51-200 employees':
        case '201-500 employees':
            $score += 2;
            break;
        case '11-50 employees':
            $score += 1;
            break;
    }
    
    return min($score, 10); // Cap at 10
}
?>