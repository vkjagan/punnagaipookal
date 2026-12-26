<?php
// Start output buffering
ob_start();
// Meta tags
$page_title = "Donate | Punnagai Pookal – Support Special Needs Education & Care";
$page_description = "Support Punnagai Pookal by donating to help provide special education, therapy, free medicines & community outreach. Your generosity transforms lives.";
$page_keywords = "donate Punnagai Pookal, special needs school fundraising, autism education donation, free medicines donation, community outreach funding";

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
require_once 'donation-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
