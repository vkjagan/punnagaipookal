<?php
$page_title = "Privacy Policy – Punnagai Pookal Madurai";
$page_description = "Our Privacy Policy explains how Punnagai Pookal Madurai collects, uses, and protects your personal information.";
$page_keywords = "privacy policy, personal data, punnagai pookal, student privacy, madurai";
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
require_once 'privacy-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
