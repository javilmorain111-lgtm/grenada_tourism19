<?php
session_start();
$loggedIn = isset($_SESSION['user_id']); // Check if user is logged in

// Get hotel details from URL
$name = $_GET['name'] ?? "Hotel Name";
$img = $_GET['img'] ?? "images/default_hotel.jpg";
$desc = $_GET['desc'] ?? "No description available.";
$stars = (int)($_GET['stars'] ?? 0);
$location = $_GET['location'] ?? "Grenada, Caribbean";
$price = $_GET['price'] ?? 0;
$bus_cost = $_GET['bus_cost'] ?? 0;
$website = $_GET['website'] ?? "#";

// Sample related hotels (add all details for proper linking)
$hotels = [
    ['name'=>'Spice Isle Hotel','img'=>'hotels.images/spiceisle.webp','desc'=>'Luxury hotel with ocean views, spa, and fine dining.','stars'=>5,'location'=>'Grand Anse','price'=>200,'bus'=>25,'website'=>'https://www.spiceisle.com'],
    ['name'=>'Sandalwood Hotel','img'=>'hotels.images/sandalwood.webp','desc'=>'Cozy hotel with modern amenities and beachfront access.','stars'=>4,'location'=>'Grand Anse','price'=>150,'bus'=>20,'website'=>'https://www.sandalwoodgrenada.com'],
    ['name'=>'Coral Reef Hotel','img'=>'hotels.images/Coralreef.webp','desc'=>'Family-friendly hotel with pools and ocean views.','stars'=>4,'location'=>'Grand Anse','price'=>180,'bus'=>22,'website'=>'https://www.coralreefgrenada.com'],
    ['name'=>'Ocean Breeze Hotel','img'=>'hotels.images/Oceanbreeze.webp','desc'=>'Charming hotel with tropical gardens and beach access.','stars'=>5,'location'=>'Grand Anse','price'=>220,'bus'=>28,'website'=>'https://www.oceanbreezegrenada.com'],
    ['name'=>'Tropical Sands Hotel','img'=>'hotels.images/tropicalsands.webp','desc'=>'All-inclusive resort with water sports and spa.','stars'=>5,'location'=>'Grand Anse','price'=>250,'bus'=>30,'website'=>'https://www.tropicalsandsgrenada.com'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($name); ?> | Hotels in Grenada</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<style>
/* your existing CSS remains unchanged */
body { margin:0; font-family:'Roboto',sans-serif; background:#e0f7fa; color:#333; }
.navbar { display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background:#003d7a; position:relative; z-index:10; flex-wrap:wrap; box-shadow:0 2px 10px rgba(0,0,0,0.2); }
.navbar .logo img { height:50px; }
.navbar ul { list-style:none; display:flex; margin:0; padding:0; gap:20px; flex-wrap:wrap; }
.navbar ul li a { text-decoration:none; color:#fff; font-weight:600; padding:8px 12px; border-radius:5px; transition:0.3s; }
.navbar ul li a:hover { background:#00bcd4; color:#003d7a; }
.hero { width:90%; max-width:1000px; margin:40px auto; text-align:center; }
.hero h1 { color:#003d7a; font-size:2.5rem; margin-bottom:10px; }
.hero p { color:#004c8c; font-size:1.2rem; }
.details-container { width:90%; max-width:1000px; margin:20px auto 50px; background:#fff; padding:30px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.2); position:relative; }
.details-container h3 { font-family:'Montserrat',sans-serif; color:#007BFF; margin-top:20px; margin-bottom:10px; font-size:1.5rem; }
.details-container p { font-size:1rem; line-height:1.6; color:#333; margin-bottom:15px; }
.stars { color:#f39c12; margin-bottom:10px; font-size:1.2rem; }
.book-btn, .back-btn, .website-btn { display:block; width:50%; max-width:220px; margin:20px auto 0; padding:14px; text-align:center; text-decoration:none; border-radius:8px; font-weight:bold; font-size:16px; transition:0.3s; text-transform:uppercase; }
.book-btn { background: linear-gradient(45deg,#ff7e5f,#feb47b); color:white; }
.book-btn:hover { background: linear-gradient(45deg,#feb47b,#ff7e5f); }
.back-btn { background:#007BFF; color:white; }
.back-btn:hover { background:#0056b3; }
.website-btn { background:#00bcd4; color:white; }
.website-btn:hover { background:#0097a7; }
.related-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; width:90%; margin:40px auto; }
.related-grid .item { background:#fff; padding:10px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); text-align:center; transition:0.3s; cursor:pointer; overflow:hidden; }
.related-grid .item:hover { transform:scale(1.05); box-shadow:0 8px 20px rgba(0,0,0,0.2); }
.related-grid .item img { width:100%; height:150px; object-fit:cover; border-radius:10px; margin-bottom:10px; }
.related-grid .item h4 { margin:0; color:#02457a; }
.related-grid .item .btn { display:inline-block; padding:6px 12px; background:#007bff; color:white; border-radius:6px; font-weight:bold; margin-top:10px; text-decoration:none; transition:0.3s; }
.related-grid .item .btn:hover { background:#0056b3; }
@media(max-width:900px){ .related-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:600px){ .related-grid{grid-template-columns:1fr;} }
</style>
</head>
<body>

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
    <h1><?php echo htmlspecialchars($name); ?></h1>
    <p><?php echo htmlspecialchars($location); ?> | Price/Night: $<?php echo htmlspecialchars($price); ?> USD</p>
</div>

<div class="details-container" data-aos="fade-up">
    <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($name); ?>" style="width:100%; border-radius:12px; margin-bottom:20px;">
    <h3>Overview</h3>
    <p><?php echo htmlspecialchars($desc); ?></p>
    <div class="stars"><?php for($i=0;$i<$stars;$i++) echo "&#9733;"; for($i=$stars;$i<5;$i++) echo "&#9734;"; ?></div>

    <?php if($loggedIn): ?>
        <a href="book_tour.php?destination=<?php echo urlencode($location); ?>&bus_cost=<?php echo urlencode($bus_cost); ?>" class="book-btn">Book Bus Tour ($<?php echo $bus_cost; ?> USD)</a>
    <?php else: ?>
        <a href="login.php?redirect=hotel_details&name=<?php echo urlencode($name); ?>" class="book-btn" style="background:red;">Login to Book Tour</a>
    <?php endif; ?>

    <a href="<?php echo htmlspecialchars($website); ?>" target="_blank" class="website-btn">Visit Hotel Website</a>
    <a href="hotels.php" class="back-btn">← Back to Hotels</a>
</div>

<h3 style="text-align:center; color:#02457a;">Other Hotels</h3>
<div class="related-grid" data-aos="fade-up">
<?php
foreach($hotels as $h){
    if($h['name'] != $name){
        $link = "hotel_details.php?name=".urlencode($h['name'])."&img=".urlencode($h['img'])."&desc=".urlencode($h['desc'])."&stars=".$h['stars']."&location=".urlencode($h['location'])."&price=".$h['price']."&bus_cost=".$h['bus']."&website=".urlencode($h['website']);
        echo "<div class='item' onclick=\"window.location.href='$link'\">";
        echo "<img src='".$h['img']."' alt='".$h['name']."'>";
        echo "<h4>".$h['name']."</h4>";
        echo "<a href='$link' class='btn'>View</a>";
        echo "</div>";
    }
}
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init();
</script>
</body>
</html>
