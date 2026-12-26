<?php
// Start output buffering
ob_start();
// Meta tags
$page_title = "Community Outreach – Punnagai Pookal Madurai";
$page_description = "Punnagai Pookal Madurai extends its impact beyond the classroom through community outreach programs, raising awareness, supporting rural families, and creating inclusive environments for children with special needs.";
$page_keywords = "community outreach, Punnagai Pookal Madurai, Aishwaryam Trust, rural support, awareness programs, inclusion for special needs, autism awareness, cerebral palsy support, rural health and education";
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
require_once 'community-outreach-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
