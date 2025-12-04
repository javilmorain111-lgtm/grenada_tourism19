<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'includes/db.php';

$successMsg = "";
$errorMsg = "";

if(isset($_POST['send_message'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if($name && $email && $message){
        $stmt = $conn->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if($stmt){
            $stmt->bind_param("ssss", $name, $email, $subject, $message);
            $stmt->execute();
            $stmt->close();
            $successMsg = "Your message has been sent successfully!";
        } else {
            $errorMsg = "Database error: ".$conn->error;
        }
    } else {
        $errorMsg = "Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | Grenada Tourism</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Roboto',sans-serif; }
body { background:#f2f7ff; color:#003d7a; scroll-behavior:smooth; }

/* Navbar */
header { background:#003d7a; position:sticky; top:0; z-index:100; }
header .logo img { height:50px; margin:10px 20px; vertical-align:middle; }
nav ul { list-style:none; display:flex; justify-content:flex-end; gap:20px; margin-right:20px; }
nav ul li a { color:white; text-decoration:none; padding:10px 15px; transition:0.3s; font-weight:600; }
nav ul li a:hover { background:#00bcd4; border-radius:6px; color:#003d7a; }

/* Container */
.container { max-width:950px; margin:50px auto; background:#fff; padding:45px; border-radius:15px; box-shadow:0 8px 30px rgba(0,0,0,0.15); transition: transform 0.3s; }
.container:hover { transform: translateY(-3px); }

/* Page Title */
h2 { text-align:center; font-size:2.4rem; margin-bottom:35px; color:#003d7a; }

/* Success & Error Messages */
.success { background:#c8f7c5; color:#2d7a2d; padding:18px; margin-bottom:25px; border-radius:8px; text-align:center; font-weight:bold; border:1px solid #7cd67c; animation: fadeIn 0.8s; }
.error { background:#f8d7da; color:#842029; padding:18px; margin-bottom:25px; border-radius:8px; text-align:center; font-weight:bold; border:1px solid #f5c2c7; animation: fadeIn 0.8s; }

/* Contact Table */
.contact-table { width:100%; border-collapse:collapse; margin-bottom:35px; }
.contact-table td { padding:15px; vertical-align:middle; border-bottom:1px solid #e0e0e0; transition: all 0.3s ease; }
.contact-table tr:hover td { background:#00bcd4; color:#fff; transform: scale(1.02); }
.contact-table td.icon { width:50px; text-align:center; font-size:1.6rem; color:#003d7a; }
.contact-table td a { text-decoration:none; color:#003d7a; font-weight:bold; transition: all 0.3s ease; }
.contact-table td a:hover { color:#fff; }

/* Form Fields */
.contact-form { margin-top:35px; }
.field { position: relative; margin-bottom:20px; }
.field i { position:absolute; left:15px; top:50%; transform:translateY(-50%); color:#003d7a; font-size:1.2rem; }
.field input, .field textarea { width:100%; padding:14px 14px 14px 45px; border-radius:8px; border:1px solid #ccc; font-size:1rem; transition: all 0.3s ease; }
.field input:focus, .field textarea:focus { border-color:#00bcd4; outline:none; box-shadow:0 0 8px rgba(0,188,212,0.3); }
textarea { height:160px; resize:none; }

/* Submit Button */
input[type="submit"] { margin-top:20px; width:100%; padding:16px; background: linear-gradient(45deg,#003d7a,#00bcd4); color:#fff; font-size:1.2rem; font-weight:bold; border:none; border-radius:8px; cursor:pointer; transition: all 0.3s ease; }
input[type="submit"]:hover { background: linear-gradient(45deg,#00bcd4,#003d7a); transform: scale(1.03); }

/* Social Icons */
.social-icons { display:flex; justify-content:center; gap:35px; margin-top:45px; }
.social-icons a { font-size:2rem; color:#003d7a; transition: all 0.3s ease; }
.social-icons a:hover { color:#00bcd4; transform: scale(1.3) rotate(-10deg); }

/* Map */
.map { margin-top:45px; border-radius:15px; overflow:hidden; box-shadow:0 5px 20px rgba(0,0,0,0.15); }

/* Gmail Button */
.gmail-button {
    display: block;
    padding: 16px;
    background: #d93025; /* Gmail red */
    color: white;
    font-size: 1.2rem;
    font-weight: bold;
    text-align: center;
    border-radius: 10px;
    margin: 25px 0;
    text-decoration: none;
    transition: 0.3s;
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}
.gmail-button:hover {
    background: #b6261d;
    transform: translateY(-3px);
}

/* Animations */
@keyframes fadeIn { 0% {opacity:0;} 100% {opacity:1;} }

/* Responsive */
@media(max-width:750px){
    .contact-table td { display:block; width:100%; text-align:left; padding:10px 0; }
    .contact-table td.icon { text-align:left; margin-bottom:5px; }
    .social-icons { flex-direction:column; gap:20px; }
    .container { padding:30px; }
    h2 { font-size:2rem; }
}
</style>
</head>
<body>

<!-- Navbar -->
<header>
    <div class="logo"><a href="index.php"><img src="images/grenada_logo.jpg" alt="Grenada Logo"></a></div>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="tours.php">Tours</a></li>
            <li><a href="beaches.php">Beaches</a></li>
            <li><a href="hotels.php">Hotels</a></li>
            <li><a href="waterfalls.php">Waterfalls</a></li>
            <li><a href="culture.php">Culture</a></li>
            <li><a href="volcanoes_and_mountains.php">Volcanoes & Mountains</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h2>Contact Us</h2>

    <?php if($successMsg): ?>
        <div class="success"><?= $successMsg ?></div>
    <?php endif; ?>

    <?php if($errorMsg): ?>
        <div class="error"><?= $errorMsg ?></div>
    <?php endif; ?>

    <!-- Contact Info Table -->
    <table class="contact-table">
        <tr>
            <td class="icon"><i class="fas fa-envelope"></i></td>
            <td><a href="mailto:info@grenadatourism.com">info@grenadatourism.com</a></td>
        </tr>
        <tr>
            <td class="icon"><i class="fab fa-facebook-square"></i></td>
            <td><a href="https://www.facebook.com/GrenadaTourism" target="_blank">Facebook</a></td>
        </tr>
        <tr>
            <td class="icon"><i class="fab fa-instagram"></i></td>
            <td><a href="https://www.instagram.com/GrenadaTourism" target="_blank">Instagram</a></td>
        </tr>
        <tr>
            <td class="icon"><i class="fas fa-envelope-open-text"></i></td>
            <td><a href="mailto:javilmorain111@gmail.com">javilmorain111@gmail.com</a></td>
        </tr>
    </table>

    <!-- Gmail Button -->
    <a href="mailto:javilmorain111@gmail.com" class="gmail-button">
        <i class="fas fa-paper-plane"></i> Email Us Directly on Gmail
    </a>

    <!-- Contact Form -->
    <div class="contact-form">
        <form method="POST" action="">
            <div class="field">
                <input type="text" name="name" required placeholder="Your Full Name">
                <i class="fas fa-user"></i>
            </div>
            <div class="field">
                <input type="email" name="email" required placeholder="Your Email">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="field">
                <input type="text" name="subject" placeholder="Subject">
                <i class="fas fa-pencil-alt"></i>
            </div>
            <div class="field">
                <textarea name="message" required placeholder="Your Message"></textarea>
                <i class="fas fa-comment"></i>
            </div>
            <input type="submit" name="send_message" value="Send Message">
        </form>
    </div>

    <!-- Social Icons -->
    <div class="social-icons">
        <a href="https://www.facebook.com/GrenadaTourism" target="_blank"><i class="fab fa-facebook"></i></a>
        <a href="https://www.instagram.com/GrenadaTourism" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="mailto:info@grenadatourism.com"><i class="fas fa-envelope"></i></a>
        <a href="mailto:javilmorain111@gmail.com"><i class="fas fa-paper-plane"></i></a>
    </div>

    <!-- Map -->
    <div class="map">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15707.355249983977!2d-61.7486!3d12.0561!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8c3d4b02f8b26a17%3A0xc10eebaccb5fe0!2sSt%20George's%2C%20Grenada!5e0!3m2!1sen!2sgd!4v00000000000" 
            width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
    </div>
</div>

</body>
</html>
