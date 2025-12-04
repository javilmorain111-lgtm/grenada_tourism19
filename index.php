<?php
session_start();
include 'includes/db.php';

// Check if user is logged in
$loggedIn = isset($_SESSION['user_id']);
$full_name = $loggedIn ? $_SESSION['full_name'] : '';

// ====== LOGIN ======
$login_error = "";
if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(!empty($email) && !empty($password)){
        // SELECT using the correct column name
        $stmt = $conn->prepare("SELECT user_id, full_name, password FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($user_id, $full_name_db, $password_hash);
        
        if($stmt->num_rows === 1){
            $stmt->fetch();
            if(password_verify($password, $password_hash)){
                // Successful login
                session_regenerate_id(true); // prevent session fixation
                $_SESSION['user_id'] = $user_id;
                $_SESSION['full_name'] = $full_name_db;
                header("Location: index.php");
                exit();
            } else {
                $login_error = "Incorrect password.";
            }
        } else {
            $login_error = "User not found.";
        }
        $stmt->close();
    } else {
        $login_error = "Please enter both email and password.";
    }
}

// ====== REGISTRATION ======
$register_errors = [];
if(isset($_POST['register'])){
    $name = trim($_POST['full_name']);
    $email = trim($_POST['reg_email']);
    $password = $_POST['reg_password'];
    $confirm = $_POST['confirm_password'];

    if($password !== $confirm){
        $register_errors[] = "Passwords do not match.";
    }

    if(empty($name) || empty($email) || empty($password)){
        $register_errors[] = "All fields are required.";
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $register_errors[] = "Invalid email format.";
    }

    if(empty($register_errors)){
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hash);

        if($stmt->execute()){
            // Auto-login after registration
            session_regenerate_id(true);
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['full_name'] = $name;
            header("Location: index.php");
            exit();
        } else {
            $register_errors[] = "Email already exists or an error occurred.";
        }
        $stmt->close();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Grenada Tourism</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
/* Reset & Fonts */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Roboto',sans-serif;}
body{background:#f2f7ff;color:#003d7a;}

/* Navbar */
.navbar{
    width:100%;position:absolute;top:0;left:0;
    padding:20px 60px;display:flex;
    justify-content:space-between;align-items:center;z-index:50;
    background:rgba(0,61,122,0.9);
}
.navbar ul{display:flex;gap:30px;list-style:none;}
.navbar ul li a{
    color:white;text-decoration:none;font-weight:600;font-size:1rem;transition:0.3s;
}
.navbar ul li a:hover,
.navbar ul li a.active{color:#00bcd4;font-weight:700;}
.hamburger{display:none;cursor:pointer;font-size:1.5rem;color:white;}

/* Hero */
.hero{width:100%;height:90vh;position:relative;overflow:hidden;}
.hero video{width:100%;height:100%;object-fit:cover;position:absolute;top:0;left:0;filter:brightness(60%);}
.hero-overlay{position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.25);}
.hero-content{
    position:absolute;top:50%;left:50%;
    transform:translate(-50%,-50%);
    text-align:center;color:white;z-index:20;
}
.hero-content h1{
    font-family:'Montserrat',sans-serif;
    font-size:4rem;font-weight:700;
    text-shadow:0 3px 10px rgba(0,0,0,0.6);
}
.hero-content p{font-size:1.3rem;margin-top:10px;max-width:600px;margin-left:auto;margin-right:auto;line-height:1.6;}
.hero-content .contact-link{margin-top:15px; display:block; font-size:0.95rem; text-decoration:underline; color:white; font-weight:bold;}
.hero-content .login-link{
    display:block; margin-top:20px; font-size:1.1rem; font-weight:bold;
    color:#00bcd4; text-decoration:underline; cursor:pointer;
}

/* Categories */
.categories{margin-top:25px;display:flex;justify-content:center;gap:20px;flex-wrap:wrap;}
.categories button{
    padding:12px 25px;border:1px solid white;
    background:rgba(255,255,255,0.1);color:white;
    border-radius:8px;backdrop-filter:blur(3px);
    cursor:pointer;font-size:1rem;transition:0.3s;
    display:flex;align-items:center;gap:10px;
}
.categories button:hover{background:white;color:#003d7a;}
.categories button i{font-size:1.3rem;}

/* Features Bottom */
.features-bottom{
    display:grid;grid-template-columns:repeat(auto-fit, minmax(250px,1fr));
    width:90%;max-width:1100px;margin:60px auto;gap:25px;
}
.feature-box{
    background:white;padding:30px;text-align:center;border-radius:15px;
    box-shadow:0 6px 20px rgba(0,0,0,0.12);transition:0.3s;
}
.feature-box:hover{transform:translateY(-5px);}
.feature-box h3{margin-bottom:15px;color:#003d7a;font-family:'Montserrat';font-size:1.4rem;}
.feature-box p{color:#444;font-size:1.05rem;line-height:1.6;}

/* Footer */
footer{text-align:center;background:#003d7a;padding:25px;color:white;margin-top:50px;font-size:0.95rem;}

/* Modals */
.modal {
    display: none;
    position: fixed;
    z-index: 999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(2px);
}

.modal-content {
    background: #fff;
    margin: 5% auto;
    padding: 30px 40px;
    border-radius: 12px;
    width: 100%;
    max-width: 400px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    position: relative;
    transition: 0.3s ease-in-out;
}

.close {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 1.5rem;
    font-weight: bold;
    color: #333;
    cursor: pointer;
}

h2 {
    font-family: 'Montserrat', sans-serif;
    color: #003d7a;
    margin-bottom: 10px;
}

.tab-buttons {
    display: flex;
    justify-content: space-around;
    margin-bottom: 20px;
}

.tab-buttons button {
    padding: 10px 25px;
    border-radius: 8px;
    border: 1px solid #003d7a;
    background: transparent;
    color: #003d7a;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}

.tab-buttons button.active, .tab-buttons button:hover {
    background: #003d7a;
    color: white;
}

.tab-content form {
    display: flex;
    flex-direction: column;
}

.tab-content input[type="text"],
.tab-content input[type="email"],
.tab-content input[type="password"] {
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 1rem;
}

.tab-content input[type="submit"] {
    padding: 12px;
    background: #003d7a;
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.tab-content input[type="submit"]:hover {
    background: #00bcd4;
}

.error {
    background: #f8d7da;
    color: #842029;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    text-align: center;
}

/* Responsive */
@media(max-width:768px){
    .navbar ul{flex-direction:column;background:rgba(0,0,0,0.8);position:absolute;top:70px;right:-200px;width:200px;padding:20px;transition:0.3s;}
    .navbar ul.show{right:0;}
    .hamburger{display:block;}
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="logo"><a href="index.php"><img src="images/grenada_logo.jpg" alt="Grenada Logo" style="height:50px;"></a></div>
    <span class="hamburger" onclick="toggleMenu()">&#9776;</span>
    <ul id="navMenu">
        <li><a href="index.php" class="<?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>">Home</a></li>
        <?php if($loggedIn): ?>
            <li><a href="tours.php" class="<?= basename($_SERVER['PHP_SELF'])=='tours.php'?'active':'' ?>">Tours</a></li>
            <li><a href="profile.php" class="<?= basename($_SERVER['PHP_SELF'])=='profile.php'?'active':'' ?>">Profile</a></li>
            <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
            <li><a onclick="openModal('loginModal')">Login / Register</a></li>
        <?php endif; ?>
        <li><a href="beaches.php">Beaches</a></li>
        <li><a href="hotels.php">Hotels</a></li>
        <li><a href="culture.php">Culture</a></li>
        <li><a href="volcanoes.php">Volcanoes & Mountains</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>
</nav>

<!-- Hero Section -->
<section class="hero">
    <video autoplay muted loop playsinline poster="images/hero-poster.jpg">
        <source src="Video.mp4" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Welcome to Grenada</h1>
        <p>Discover the serene beaches, vibrant culture, and breathtaking landscapes of the Spice Isle.  
        Your adventure starts here — explore, relax, and create unforgettable memories.</p>
        <div class="categories">
            <button onclick="location.href='about.php'"><i class="fas fa-info-circle"></i> About Grenada</button>
            <button onclick="location.href='culture.php'"><i class="fas fa-landmark"></i> Culture</button>
        </div>
        <a href="contact.php" class="contact-link">Contact Us</a>
        <?php if(!$loggedIn): ?>
            <span class="login-link" onclick="openModal('loginModal')">Login to view tours & book your adventure!</span>
        <?php endif; ?>
    </div>
</section>

<!-- Features Bottom Section -->
<section class="features-bottom">
    <div class="feature-box"><h3>Relax & Enjoy</h3><p>Unwind on pristine beaches and immerse yourself in Grenada’s natural beauty.</p></div>
    <div class="feature-box"><h3>Cultural Wonders</h3><p>Experience vibrant festivals, local art, and the rich heritage of the island.</p></div>
    <div class="feature-box"><h3>Adventure Awaits</h3><p>Hike through lush mountains, waterfalls, and volcanoes for unforgettable memories.</p></div>
    <div class="feature-box"><h3>Friendly Locals</h3><p>Meet welcoming communities and enjoy the warmth of Grenadian hospitality.</p></div>
</section>

<!-- Login / Register Modal -->
<!-- Login / Register Modal -->
<div id="loginModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('loginModal')">&times;</span>

        <h2>Welcome Back!</h2>
        <p style="text-align:center;color:#555;margin-bottom:20px;">Login or create a new account</p>

        <!-- Tab Buttons -->
        <div class="tab-buttons">
            <button id="loginBtn" class="active" onclick="showTab('loginTab', this)">Login</button>
            <button id="registerBtn" onclick="showTab('registerTab', this)">Register</button>
        </div>

        <!-- Login Form -->
        <div id="loginTab" class="tab-content">
            <?php if($login_error) echo "<div class='error'>$login_error</div>"; ?>
            <form method="POST">
                <input type="email" name="email" placeholder="Email" required autofocus>
                <input type="password" name="password" placeholder="Password" required>
                <input type="submit" name="login" value="Login">
            </form>
            <p style="margin-top:10px;font-size:0.9rem;color:#777;">Don't have an account? <span style="color:#00bcd4;cursor:pointer;" onclick="showTab('registerTab', document.getElementById('registerBtn'));">Sign Up</span></p>
        </div>

        <!-- Register Form -->
        <div id="registerTab" class="tab-content" style="display:none;">
            <?php if(!empty($register_errors)) foreach($register_errors as $e) echo "<div class='error'>$e</div>"; ?>
            <form method="POST">
                <input type="text" name="full_name" placeholder="Full Name" required>
                <input type="email" name="reg_email" placeholder="Email" required>
                <input type="password" name="reg_password" placeholder="Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                <input type="submit" name="register" value="Sign Up">
            </form>
            <p style="margin-top:10px;font-size:0.9rem;color:#777;">Already have an account? <span style="color:#00bcd4;cursor:pointer;" onclick="showTab('loginTab', document.getElementById('loginBtn'));">Login</span></p>
        </div>
    </div>
</div>


<footer>
    <p>&copy; 2025 Grenada Tourism. All Rights Reserved.</p>
</footer>

<script>
function openModal(id){document.getElementById(id).style.display='block';document.querySelector("#"+id+" input").focus();}
function closeModal(id){document.getElementById(id).style.display='none';}
function showTab(tab){document.getElementById('loginTab').style.display='none';document.getElementById('registerTab').style.display='none';document.getElementById(tab).style.display='block';}
window.onclick = function(e){if(e.target.className==='modal'){e.target.style.display='none';}}; 
window.addEventListener("keydown", function(e){if(e.key==='Escape'){document.querySelectorAll('.modal').forEach(m=>m.style.display='none');}});
function toggleMenu(){document.getElementById('navMenu').classList.toggle('show');}
</script>
</body>
</html>
