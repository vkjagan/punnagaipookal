
<?php
$page_title = "Cookies Policy – Punnagai Pookal Madurai";
$page_description = "Learn how Punnagai Pookal Madurai uses cookies to enhance your website browsing experience.";
$page_keywords = "cookies policy, website cookies, punnagai pookal, madurai";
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
require_once 'cookies-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
