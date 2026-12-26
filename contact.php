<?php
// header.php
// Define variables for title and meta tags
$page_title = "Contact Us | Punnagai Pookal Madurai – தொடர்புக்கு | அறிவுசார் மாற்றுத்திறனுடையோர் சிறப்புப் பள்ளி";
$page_description = "Get in touch with Punnagai Pookal Madurai (புன்னகைப் பூக்கள் மதுரை), a special needs school run by Aishwaryam Trust, providing education and care for children with autism, cerebral palsy, muscular dystrophy, and intellectual disabilities. தொடர்புக்கு: ஆட்டிசம், செரிப்ரல் பால்சி, மஸ்குலர் டிஸ்ட்ரோபி மற்றும் அறிவுத்திறன் குறைபாடு உள்ள சிறப்பு குழந்தைகளுக்கான உதவி.";
$page_keywords = "Contact Punnagai Pookal, தொடர்புக்கு புன்னகைப் பூக்கள் மதுரை, special needs school Madurai, அறிவுசார் மாற்றுத்திறனுடையோர் பள்ளி, autism care Madurai, ஆட்டிசம் கல்வி, cerebral palsy support, செரிப்ரல் பால்சி பராமரிப்பு, muscular dystrophy help, மஸ்குலர் டிஸ்ட்ரோபி, intellectual disabilities education, அறிவுத்திறன் குறைபாடு கல்வி";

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
require_once 'contact-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
