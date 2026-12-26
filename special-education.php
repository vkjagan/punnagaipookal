<?php
// Start output buffering
ob_start();

// header.php
$page_title = "புன்னகைப் பூக்கள் மதுரை – சிறப்பு கல்வி மற்றும் தனிப்பட்ட கற்றல் திட்டங்கள்";
$page_description = "புன்னகைப் பூக்கள் மதுரை, Aishwaryam Trust நடத்தும் சிறப்பு கல்வி மையம். ஆட்டிசம், மூளைப் பக்கவாதம், தசைச் சிதைவு மற்றும் அறிவுசார் மாற்றுத்திறன்கள் கொண்ட குழந்தைகளுக்கு தனிப்பட்ட கற்றல் திட்டங்கள், சிகிச்சை மற்றும் முழுமையான ஆதரவு வழங்கப்படுகிறது.";
$page_keywords = "புன்னகைப் பூக்கள் மதுரை, Punnagai Pookal Madurai, special education, சிறப்பு கல்வி, autism support, ஆட்டிசம், cerebral palsy care, மூளைப் பக்கவாதம், muscular dystrophy education, தசைச் சிதைவு, intellectual disability, அறிவுசார் மாற்றுத்திறன்கள், individualized learning plans";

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
require_once 'special-education-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
