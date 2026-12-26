<?php
// Start output buffering
ob_start();

// Meta tags
$page_title = "Free Medicines Distribution – Punnagai Pookal Madurai";
$page_description = "Punnagai Pookal Madurai provides free medicine distribution for children with special needs and rural communities, ensuring access to essential treatments and healthcare support.";
$page_keywords = "free medicines, Punnagai Pookal Madurai, Aishwaryam Trust, healthcare support, rural medicine distribution, special needs care, autism medicine, cerebral palsy medicine, muscular dystrophy medicine";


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
require_once 'free-medicines-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
