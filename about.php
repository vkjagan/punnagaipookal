<?php
// Start output buffering
ob_start();
$page_title = "About Us – Punnagai Pookal Madurai | அறிவுசார் மாற்றுத்திறனுடையோர் சிறப்புப் பள்ளி - Aishwaryam Trust";
$page_description = "புன்னகைப் பூக்கள் மதுரை, ஐஸ்வர்யம் டிரஸ்ட் நடத்தும் அறிவுசார் மாற்றுத்திறனுடையோர் சிறப்புப் பள்ளி. ஆட்டிசம், செரிப்ரல் பால்சி, மஸ்குலர் டிஸ்ட்ரோபி மற்றும் அறிவுத்திறன் குறைபாடு உள்ள சிறப்பு குழந்தைகளுக்கு கல்வி மற்றும் பராமரிப்பு. இலவச மருந்து விநியோகம் மற்றும் ஊரக சுகாதார முகாம்கள் நடத்தப்படுகின்றன.";
$page_keywords = "புன்னகைப் பூக்கள் மதுரை, Aishwaryam Trust, அறிவுசார் மாற்றுத்திறனுடையோர் பள்ளி, ஆட்டிசம் கல்வி, செரிப்ரல் பால்சி பராமரிப்பு, மஸ்குலர் டிஸ்ட்ரோபி, அறிவுத்திறன் குறைபாடு, இலவச மருந்து, ஊரக சுகாதார முகாம், inclusive education Madurai";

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
require_once 'about-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
