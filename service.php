<?php
// Start output buffering
ob_start();

// header.php
$page_title = "Special Features – Punnagai Pookal Madurai | சிறப்பு அம்சங்கள்";
$page_description = "Special features of Punnagai Pookal Madurai, a special school run by Aishwaryam Trust: the disabilities we support and specialised training for children with autism, cerebral palsy, muscular dystrophy and intellectual disabilities. சிறப்பு அம்சங்கள்.";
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
require_once 'service-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
