<?php
// Start output buffering
ob_start();
$page_title = "About Aishwaryam Trust – Founders & Board | Punnagai Pookal Madurai";
$page_description = "Aishwaryam Trust is a non-profit initiative that runs Punnagai Pookal Madurai, a special school for children with special needs, and the Nethravathi Pain, Palliative Care & Rehabilitation Centre in Vilachery, Madurai. ஐஸ்வர்யம் அறக்கட்டளை பற்றி.";
$page_keywords = "Aishwaryam Trust, Aishwaryam Trust Madurai, Punnagai Pookal trust, Nethravathi palliative care Madurai, ஐஸ்வர்யம் அறக்கட்டளை, non-profit trust Madurai, Aishwaryam Trust board members, FCRA compliant trust";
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
require_once 'aishwaryamtrust-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
