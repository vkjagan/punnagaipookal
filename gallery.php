<?php
// Start output buffering
ob_start();
// Meta tags
$page_title = "Gallery – Punnagai Pookal Madurai";
$page_description = "Explore the gallery of Punnagai Pookal Madurai showcasing events, therapy sessions, community outreach programs, and special moments of joy with children and families.";
$page_keywords = "gallery, Punnagai Pookal Madurai photos, event gallery, special needs school images, autism therapy photos, cerebral palsy support images, community outreach pictures, Aishwaryam Trust";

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
require_once 'gallery-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
