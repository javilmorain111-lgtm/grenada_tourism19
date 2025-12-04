<?php
session_start();
$loggedIn = isset($_SESSION['user_id']); // Check if user is logged in

// Features / Volcanoes & Mountains
$features = [
    [
        'title'=>'Underwater Volcano',
        'img'=>'Volcano.images/Main volcano image.webp',
        'link'=>'volcano_mountain_details.php?name=Underwater%20Volcano',
        'desc'=>'Explore the underwater volcano that affects the Sulphur Springs.',
        'bus_cost'=>30
    ],
    [
        'title'=>'Sulphur Springs',
        'img'=>'Volcano.images/MAinsulphurspring image.webp',
        'link'=>'volcano_mountain_details.php?name=Sulphur%20Springs',
        'desc'=>'A natural thermal area influenced by volcanic activity.',
        'bus_cost'=>25
    ],
    [
        'title'=>'Mt. St. Catherine',
        'img'=>'Volcano.images/Mainmountain.webp',
        'link'=>'volcano_mountain_details.php?name=Mt.%20St.%20Catherine',
        'desc'=>'Hike the highest peak in Grenada with breathtaking views.',
        'bus_cost'=>35
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Volcanoes & Mountains | Grenada</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<style>
/* Keep your existing CSS unchanged */
html, body { margin:0; padding:0; font-family:'Roboto',sans-serif; color:#333; }
.bg-video { position:fixed; top:0; left:0; width:100%; height:100%; object-fit:cover; z-index:-1; }
.navbar { display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background:rgba(0,61,122,0.9); flex-wrap:wrap; box-shadow:0 2px 10px rgba(0,0,0,0.1); position:relative; z-index:10; }
.navbar .logo img { height:50px; }
.navbar ul { list-style:none; display:flex; margin:0; padding:0; flex-wrap:wrap; gap:20px; }
.navbar ul li a { text-decoration:none; color:#fff; font-weight:600; padding:8px 12px; border-radius:5px; transition:0.3s; }
.navbar ul li a:hover { background:#00bcd4; color:#003d7a; }
.hero { position:relative; height:350px; display:flex; justify-content:center; align-items:center; text-align:center; overflow:hidden; z-index:1; }
.hero h1, .hero p { color:#fff; text-shadow:2px 2px 8px rgba(0,0,0,0.6); }
.section-title { text-align:center; font-size:2rem; margin:40px 0 20px; color:#02457a; font-weight:bold; position:relative; z-index:1; }
.features-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:25px; width:90%; max-width:1200px; margin:0 auto 50px; position:relative; z-index:1; }
.feature-card { background: rgba(255,255,255,0.85); backdrop-filter:blur(10px); padding:0; border-radius:12px; overflow:hidden; box-shadow:0 6px 20px rgba(0,0,0,0.15); position:relative; transition:0.3s; cursor:pointer; text-decoration:none; color:black; }
.feature-card:hover { transform:translateY(-5px) scale(1.02); box-shadow:0 10px 25px rgba(0,0,0,0.25); }
.feature-card img { width:100%; height:230px; object-fit:cover; transition:0.5s; }
.feature-card:hover img { transform:scale(1.05); filter:brightness(90%); }
.feature-card h3 { font-family:'Montserrat',sans-serif; font-size:1.5rem; color:#003d7a; padding:15px 20px 5px 20px; margin:0; }
.feature-card p { padding:0 20px 15px 20px; font-size:0.95rem; color:#555; margin:0; }
.feature-card .book-btn { display:block; width:80%; margin:10px auto 20px; padding:12px; text-align:center; border-radius:8px; font-weight:bold; background:linear-gradient(45deg,#ff7e5f,#feb47b); color:white; text-decoration:none; transition:0.3s; }
.feature-card .book-btn:hover { background:linear-gradient(45deg,#feb47b,#ff7e5f); }
.about-preview { width:90%; max-width:1000px; margin:40px auto; padding:20px; background: rgba(255,255,255,0.85); backdrop-filter:blur(10px); border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); text-align:center; position:relative; z-index:1; }
.about-preview a { display:inline-block; padding:10px 18px; background:#007BFF; color:white; border-radius:6px; font-weight:bold; text-decoration:none; transition:0.3s; }
.about-preview a:hover { background:#0056b3; }
@media(max-width:900px){.features-grid{grid-template-columns:repeat(2,1fr);} .hero h1{font-size:2.5rem;} }
@media(max-width:650px){.features-grid{grid-template-columns:1fr;} .hero h1{font-size:2.2rem;} }
</style>
</head>
<body>

<video class="bg-video" autoplay muted loop>
    <source src="volcano_video.mp4" type="video/mp4">
</video>

<nav class="navbar">
    <div class="logo"><a href="index.php"><img src="images/grenada_logo.jpg" alt="Grenada Logo"></a></div>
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

<div class="hero">
    <h1>Volcanoes & Mountains of Grenada</h1>
    <p>Explore majestic mountains, underwater volcanoes, and the Sulphur Springs. Click images to learn more.</p>
</div>

<section class="about-preview">
    <h2>About Grenada's Mountains & Volcanoes</h2>
    <p>Grenada is home to stunning volcanic landscapes, lush mountains, and geothermal wonders such as Sulphur Springs. Adventure seekers and nature lovers can explore hiking trails, scenic viewpoints, and unique volcanic formations across the island.</p>
    <a href="about.php">Read More</a>
</section>

<h2 class="section-title">Explore the Volcanoes & Mountains</h2>
<section class="features-grid" data-aos="fade-up">
<?php
foreach($features as $feature){
    echo "<div class='feature-card'>";
    echo "<a href='{$feature['link']}'>";
    echo "<img src='{$feature['img']}' alt='{$feature['title']}'>";
    echo "<h3>{$feature['title']}</h3>";
    echo "<p>{$feature['desc']}</p>";
    echo "</a>";

    // Booking button based on login
  $item_name = urlencode($feature['title']);
$item_type = urlencode('Volcano & Mountain');
$item_cost = $feature['bus_cost'];
$item_location = urlencode('Grenada'); // or specific location if available
$item_activities = urlencode($feature['desc']);

if($loggedIn){
    $book_link = "book_tour.php?name=$item_name&type=$item_type&cost=$item_cost&location=$item_location&activities=$item_activities";
    echo "<a href='$book_link' class='book-btn'>Book Bus Tour ($$item_cost USD)</a>";
} else {
    echo "<a href='login.php?redirect=volcanoes_and_mountains' class='book-btn' style='background:red;'>Login to Book Tour</a>";
}


    echo "</div>";
}
?>
</section>

<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init();
</script>
</body>
</html>
