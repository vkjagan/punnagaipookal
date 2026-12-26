<?php
// Start output buffering
ob_start();
$page_title = "Our Team – புன்னகைப் பூக்கள் மதுரை | Punnagai Pookal Madurai";
$page_description = "Meet our dedicated team of educators, therapists, and specialists at Punnagai Pookal Madurai (புன்னகைப் பூக்கள் மதுரை), committed to empowering children with special needs through quality education and therapy. சிறப்பு தேவைகள் கொண்ட குழந்தைகளை கல்வி மற்றும் சிகிச்சை மூலம் மேம்படுத்த அர்ப்பணிப்புடன் பணியாற்றும் எங்கள் ஆசிரியர்கள், சிகிச்சையாளர்கள் மற்றும் நிபுணர்களை சந்தியுங்கள்.";
$page_keywords = "Punnagai Pookal Madurai staff, புன்னகைப் பூக்கள் மதுரை ஆசிரியர்கள், special educators, சிறப்பு ஆசிரியர்கள், therapists, சிகிச்சையாளர்கள், physiotherapist, உடற் சிகிச்சையாளர், autism educators, ஆட்டிசம் ஆசிரியர்கள், special needs teachers, சிறப்பு தேவைகள் கல்வி, rehabilitation specialists, புனர்வாழ்வு நிபுணர்கள்";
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
require_once 'staff-content.php'; 

// Include the footer
require_once 'assets/includes/footer.php';
?>
