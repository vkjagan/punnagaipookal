<?php
// Start output buffering
ob_start();
// Meta tags
$page_title = "Therapy Support – Punnagai Pookal Madurai";
$page_description = "Punnagai Pookal Madurai offers specialized therapy support, including speech therapy, occupational therapy, and physiotherapy, to help children with special needs reach their full potential.";
$page_keywords = "therapy support, Punnagai Pookal Madurai, speech therapy, occupational therapy, physiotherapy, autism therapy, cerebral palsy therapy, special needs rehabilitation, Aishwaryam Trust";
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
require_once 'therapy-support-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
