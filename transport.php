<?php
// Start output buffering
ob_start();
$page_title = "School Transportation – Punnagai Pookal Madurai | Safe & Convenient Transport for Special Needs Children";
$page_description = "Safe and convenient school transportation for children with special needs at Punnagai Pookal Madurai, a special school run by Aishwaryam Trust in Madurai, Tamil Nadu. பாதுகாப்பான மற்றும் வசதியான பள்ளி போக்குவரத்து.";
$page_keywords = "school transport Madurai, special needs school transport, safe school transport for special children, Punnagai Pookal transport, Aishwaryam Trust, autism school transport Madurai, பள்ளி போக்குவரத்து, சிறப்பு குழந்தைகள் போக்குவரத்து";
?>

<?php
// index.php
// This is the main file that brings all the parts together for the homepage.
// For other pages like about.php, you would include header, navigation, footer,
// and then the specific content file for that page (e.g., about_content.php).

// Include the header
require_once 'assets/includes/header.php';
 
// Include the navigation
require_once 'assets/includes/navigation.php';

// Include the main content for the homepage
// For an "About Us" page (e.g., about.php), you would include 'about_content.php' here.
require_once 'transport-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
