<?php
$page_title = "Terms & Conditions – Punnagai Pookal Madurai";
$page_description = "Read the Terms & Conditions for using the Punnagai Pookal Madurai website, including acceptable use and content rights.";
$page_keywords = "terms and conditions, punnagai pookal, school terms, usage policy, madurai";
$page_robots = "noindex, nofollow"; // Template copy of the Terms page: keep it out of search results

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
require_once 'template-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
