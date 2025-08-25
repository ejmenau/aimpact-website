<?php
// Utility Functions

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function get_page_title($page = '') {
    $base_title = SITE_NAME . ' - Fortune 500 AI Strategy for Growing Businesses';
    
    switch($page) {
        case 'assessment':
            return 'Free AI Readiness Assessment - ' . SITE_NAME;
        case 'ai-mistakes-guide':
            return '5 AI Mistakes Costing SMBs $100K+ - Free Strategic Guide';
        case 'ai-mistakes-content':
            return 'AI Mistakes Prevention Guide - ' . SITE_NAME;
        case 'blog':
            return 'AI Strategy Resources - ' . SITE_NAME;
        case 'podcast':
            return 'Brainstorming Podcast - ' . SITE_NAME;
        case 'about':
            return 'About Us - ' . SITE_NAME;
        case 'contact':
            return 'Contact - ' . SITE_NAME;
        default:
            return $base_title;
    }
}

function get_current_page() {
    $page = basename($_SERVER['PHP_SELF'], '.php');
    return $page === 'index' ? 'home' : $page;
}

function is_active_page($page) {
    return get_current_page() === $page ? 'active' : '';
}

function format_phone($phone) {
    return preg_replace('/[^0-9]/', '', $phone);
}

function send_email($to, $subject, $message, $headers = '') {
    if (ENVIRONMENT === 'development') {
        // Log email instead of sending in development
        error_log("EMAIL TO: $to\nSUBJECT: $subject\nMESSAGE: $message");
        return true;
    }
    
    return mail($to, $subject, $message, $headers);
}
?>