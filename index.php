<?php
// Start output buffering
ob_start();

// header.php
$page_title = "புன்னகைப் பூக்கள் மதுரை – அறிவுசார் மாற்றுத்திறனுடையோர் சிறப்புப் பள்ளி";
$page_description = "புன்னகைப் பூக்கள் மதுரை - அறிவுசார் மாற்றுத்திறனுடையோர் சிறப்புப் பள்ளி, run by Aishwaryam Trust, supports children with special needs, including autism, cerebral palsy, muscular dystrophy, and intellectual disabilities. We also conduct free medicine distribution and health camps in rural communities.";
$page_keywords = "புன்னகைப் பூக்கள் மதுரை, Punnagai Pookal Madurai, Aishwaryam Trust, special needs school, autism support, cerebral palsy care, muscular dystrophy education, intellectual disability, free medicines, rural health camps, Madurai special education";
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
require_once 'index-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
