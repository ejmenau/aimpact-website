<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Set JSON response headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

// Check if request is POST and has JSON content
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
    exit;
}

try {
    // Validate required data
    if (!isset($data['userInfo']) || !isset($data['responses']) || !isset($data['score'])) {
        throw new Exception('Missing required assessment data');
    }
    
    $userInfo = $data['userInfo'];
    $responses = $data['responses'];
    $results = $data;
    
    // Validate user info
    $requiredFields = ['name', 'email', 'company', 'jobTitle', 'industry'];
    foreach ($requiredFields as $field) {
        if (empty($userInfo[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }
    
    // Validate email
    if (!filter_var($userInfo['email'], FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email address');
    }
    
    // Generate unique token for results access
    $token = bin2hex(random_bytes(32));
    
    // Save to CSV with comprehensive data
    $csvFile = '../data/interactive-assessments.csv';
    $csvDir = dirname($csvFile);
    
    if (!file_exists($csvDir)) {
        mkdir($csvDir, 0755, true);
    }
    
    // CSV headers
    $csvHeaders = [
        'timestamp', 'token', 'name', 'email', 'company', 'job_title', 'phone', 
        'industry', 'company_size', 'annual_revenue', 'score', 'readiness_level',
        'category', 'priority', 'recommended_service', 'time_taken_minutes',
        'strategic_score', 'team_score', 'technical_score', 'governance_score', 
        'investment_score', 'primary_challenge', 'ai_connection', 'team_knowledge',
        'data_situation', 'budget_range', 'success_definition', 'timeline', 'completed_at'
    ];
    
    if (!file_exists($csvFile)) {
        $fp = fopen($csvFile, 'w');
        fputcsv($fp, $csvHeaders);
        fclose($fp);
    }
    
    // Prepare CSV data
    $csvData = [
        $data['completedAt'],
        $token,
        $userInfo['name'] ?? '',
        $userInfo['email'] ?? '',
        $userInfo['company'] ?? '',
        $userInfo['jobTitle'] ?? '',
        $userInfo['phone'] ?? '',
        $userInfo['industry'] ?? '',
        $userInfo['companySize'] ?? '',
        $userInfo['annualRevenue'] ?? '',
        $data['score'] ?? 0,
        $data['readinessLevel'] ?? '',
        $data['category'] ?? '',
        $data['priority'] ?? 'Medium',
        $data['recommendedService'] ?? '',
        $data['timeTaken'] ?? 0,
        $data['sectionScores']['strategic'] ?? 0,
        $data['sectionScores']['team'] ?? 0,
        $data['sectionScores']['technical'] ?? 0,
        $data['sectionScores']['governance'] ?? 0,
        $data['sectionScores']['investment'] ?? 0,
        $responses['q2']['text'] ?? '', // Primary business challenge
        $responses['q3']['text'] ?? '', // AI-business connection
        $responses['q5']['text'] ?? '', // Team knowledge
        $responses['q9']['text'] ?? '', // Data situation
        $responses['q17']['text'] ?? '', // Budget range
        $responses['q18']['text'] ?? '', // Success definition
        $responses['q19']['text'] ?? '', // Timeline
        $data['completedAt']
    ];
    
    // Save to CSV
    $fp = fopen($csvFile, 'a');
    if (!$fp) {
        throw new Exception('Unable to save assessment data');
    }
    fputcsv($fp, $csvData);
    fclose($fp);
    
    // Save detailed results to JSON file for results page
    $resultsFile = "../data/results/assessment-{$token}.json";
    $resultsDir = dirname($resultsFile);
    
    if (!file_exists($resultsDir)) {
        mkdir($resultsDir, 0755, true);
    }
    
    file_put_contents($resultsFile, json_encode($data, JSON_PRETTY_PRINT));
    
    // Send detailed notification email to consultant
    sendLeadNotificationEmail($data, $token);
    
    // Send confirmation email to user
    sendUserConfirmationEmail($data, $token);
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Assessment completed successfully',
        'token' => $token,
        'score' => $data['score'],
        'readinessLevel' => $data['readinessLevel']
    ]);
    
} catch (Exception $e) {
    error_log("Assessment submission error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

function sendLeadNotificationEmail($data, $token) {
    $userInfo = $data['userInfo'];
    $responses = $data['responses'];
    $score = $data['score'];
    $readinessLevel = $data['readinessLevel'];
    
    $subject = "🔥 NEW AI Assessment Completed - {$userInfo['company']} (Score: {$score}/100)";
    
    $message = "NEW AI READINESS ASSESSMENT COMPLETED\n\n";
    $message .= "=== LEAD INFORMATION ===\n";
    $message .= "Name: {$userInfo['name']}\n";
    $message .= "Email: {$userInfo['email']}\n";
    $message .= "Company: {$userInfo['company']}\n";
    $message .= "Title: {$userInfo['jobTitle']}\n";
    $message .= "Phone: " . ($userInfo['phone'] ?? 'Not provided') . "\n";
    $message .= "Industry: {$userInfo['industry']}\n";
    $message .= "Company Size: " . ($userInfo['companySize'] ?? 'Not provided') . "\n";
    $message .= "Annual Revenue: " . ($userInfo['annualRevenue'] ?? 'Not provided') . "\n\n";
    
    $message .= "=== ASSESSMENT RESULTS ===\n";
    $message .= "Overall Score: {$score}/100\n";
    $message .= "Readiness Level: {$readinessLevel}\n";
    $message .= "Category: {$data['category']}\n";
    $message .= "Priority Level: {$data['priority']}\n";
    $message .= "Recommended Service: {$data['recommendedService']}\n";
    $message .= "Time Taken: {$data['timeTaken']} minutes\n\n";
    
    $message .= "=== SECTION BREAKDOWN ===\n";
    $message .= "Strategic Alignment: {$data['sectionScores']['strategic']}/100\n";
    $message .= "Team & Culture: {$data['sectionScores']['team']}/100\n";
    $message .= "Technical Infrastructure: {$data['sectionScores']['technical']}/100\n";
    $message .= "Governance & Risk: {$data['sectionScores']['governance']}/100\n";
    $message .= "Investment & ROI: {$data['sectionScores']['investment']}/100\n\n";
    
    $message .= "=== KEY INSIGHTS ===\n";
    $message .= "Primary Business Challenge: " . ($responses['q2']['text'] ?? 'Not answered') . "\n";
    $message .= "AI-Business Connection Level: " . ($responses['q3']['text'] ?? 'Not answered') . "\n";
    $message .= "Team AI Knowledge: " . ($responses['q5']['text'] ?? 'Not answered') . "\n";
    $message .= "Current Data Situation: " . ($responses['q9']['text'] ?? 'Not answered') . "\n";
    $message .= "Budget Range: " . ($responses['q17']['text'] ?? 'Not answered') . "\n";
    $message .= "Expected Timeline: " . ($responses['q19']['text'] ?? 'Not answered') . "\n";
    $message .= "Success Definition: " . ($responses['q18']['text'] ?? 'Not answered') . "\n\n";
    
    $message .= "=== NEXT STEPS ===\n";
    $message .= getNextStepsRecommendation($data['priority'], $score) . "\n\n";
    
    $message .= "=== ASSESSMENT ACCESS ===\n";
    $message .= "Results URL: " . SITE_URL . "/assessment-results.php?token={$token}\n";
    $message .= "Token: {$token}\n\n";
    
    $message .= "Assessment completed at: {$data['completedAt']}\n";
    
    $headers = "From: " . SITE_EMAIL . "\r\n";
    $headers .= "Reply-To: {$userInfo['email']}\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Send to assessment email (could be different from contact email)
    $assessmentEmail = defined('ASSESSMENT_EMAIL') ? ASSESSMENT_EMAIL : CONTACT_EMAIL;
    send_email($assessmentEmail, $subject, $message, $headers);
}

function sendUserConfirmationEmail($data, $token) {
    $userInfo = $data['userInfo'];
    $score = $data['score'];
    $readinessLevel = $data['readinessLevel'];
    
    $subject = "Your AI Readiness Assessment Results - {$readinessLevel}";
    
    $message = "Hi {$userInfo['name']},\n\n";
    $message .= "Thank you for completing our AI Readiness Assessment! Your results are ready.\n\n";
    
    $message .= "=== YOUR RESULTS ===\n";
    $message .= "• AI Readiness Score: {$score}/100\n";
    $message .= "• Readiness Level: {$readinessLevel}\n";
    $message .= "• Recommended Next Step: {$data['recommendedService']}\n\n";
    
    $message .= "=== WHAT'S NEXT ===\n";
    $message .= "1. Your detailed PDF report will be delivered within 24 hours\n";
    $message .= "2. The report includes personalized recommendations specific to {$userInfo['company']}\n";
    $message .= "3. I'll personally review your results and may reach out with additional insights\n\n";
    
    $message .= "=== VIEW YOUR RESULTS ===\n";
    $message .= "You can view your complete results and recommendations at:\n";
    $message .= SITE_URL . "/assessment-results.php?token={$token}\n\n";
    
    $message .= "=== SCHEDULE A CALL ===\n";
    $message .= "Based on your {$readinessLevel} status, I'd love to discuss your specific situation.\n";
    $message .= "Schedule a complimentary 20-minute strategy call:\n";
    $message .= "Reply to this email or visit: " . SITE_URL . "/contact.php\n\n";
    
    $message .= getPersonalizedMessage($data) . "\n\n";
    
    $message .= "Best regards,\n";
    $message .= "Eric Menau\n";
    $message .= "AI Strategy Consultant\n";
    $message .= SITE_EMAIL . "\n";
    $message .= SITE_PHONE . "\n";
    $message .= SITE_URL . "\n\n";
    
    $message .= "P.S. Based on your {$readinessLevel} status, you might find our guide\n";
    $message .= "\"" . getRecommendedResource($score) . "\" particularly valuable.\n";
    $message .= "I'll include it with your detailed report.\n";
    
    $headers = "From: " . SITE_EMAIL . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    send_email($userInfo['email'], $subject, $message, $headers);
}

function getNextStepsRecommendation($priority, $score) {
    switch ($priority) {
        case 'High':
            return "HIGH PRIORITY LEAD - Contact within 24 hours. Schedule strategy call immediately. Strong budget and clear ROI focus.";
        case 'Low':
            return "LOW PRIORITY LEAD - Add to nurture sequence. May not be ready for investment yet.";
        default:
            return "MEDIUM PRIORITY LEAD - Contact within 2-3 business days. Good potential for conversion.";
    }
}

function getPersonalizedMessage($data) {
    $score = $data['score'];
    $category = $data['category'];
    $company = $data['userInfo']['company'];
    
    switch ($category) {
        case 'foundation':
            return "Your assessment shows {$company} is in the foundation-building stage. This is actually great news - you can avoid the costly mistakes that many companies make when they rush into AI without proper preparation. The companies that build strong foundations first are 3x more likely to see positive ROI from their AI investments.";
            
        case 'early_stage':
            return "Your score of {$score} indicates {$company} has solid foundational elements but needs strategic planning before diving into AI. You're well-positioned to avoid common pitfalls and see faster results than most companies. The key is creating a clear roadmap that aligns AI initiatives with your specific business goals.";
            
        case 'implementation':
            return "Excellent! With a score of {$score}, {$company} is implementation-ready. You have the foundation and focus needed to move beyond planning to actual AI deployment. The critical factor now is choosing the right approach and partners to ensure your pilot projects scale successfully.";
            
        case 'advanced':
            return "Outstanding! You're in the top 10% of companies in AI readiness. {$company} is positioned to become an industry leader in AI adoption. Your focus should be on scaling strategically, building governance frameworks, and creating sustainable competitive advantages through AI.";
            
        default:
            return "Thank you for completing the assessment. Your detailed results provide a clear picture of where {$company} stands and the specific steps needed to implement AI successfully.";
    }
}

function getRecommendedResource($score) {
    if ($score <= 25) return "The Pre-AI Checklist: 5 Things to Fix Before Implementing AI";
    if ($score <= 50) return "AI Strategy Roadmap for Growing Businesses";
    if ($score <= 75) return "From Pilot to Production: Scaling AI Successfully";
    return "Enterprise AI Governance Framework";
}
?>