<?php
session_start();

// Check if user is logged in using session set on login page
$loggedIn = isset($_SESSION['user_id']); // TRUE if user logged in
$user_name = $_SESSION['user_name'] ?? ''; // optional, for display

$hotels = [
    ['name'=>'Spice Isle Hotel','img'=>'hotels.images/spiceisle.webp','desc'=>'Luxury hotel with ocean views, spa, and fine dining.','stars'=>5,'location'=>'Grand Anse','price'=>200,'bus'=>25,'website'=>'https://www.spiceisle.com'],
    ['name'=>'Sandalwood Hotel','img'=>'hotels.images/sandalwood.webp','desc'=>'Cozy hotel with modern amenities and beachfront access.','stars'=>4,'location'=>'Grand Anse','price'=>150,'bus'=>20,'website'=>'https://www.sandalwoodgrenada.com'],
    ['name'=>'Coral Reef Hotel','img'=>'hotels.images/Coralreef.webp','desc'=>'Family-friendly hotel with pools and ocean views.','stars'=>4,'location'=>'Grand Anse','price'=>180,'bus'=>22,'website'=>'https://www.coralreefgrenada.com'],
    ['name'=>'Ocean Breeze Hotel','img'=>'hotels.images/Oceanbreeze.webp','desc'=>'Charming hotel with tropical gardens and beach access.','stars'=>5,'location'=>'Grand Anse','price'=>220,'bus'=>28,'website'=>'https://www.oceanbreezegrenada.com'],
    ['name'=>'Tropical Sands Hotel','img'=>'hotels.images/tropicalsands.webp','desc'=>'All-inclusive resort with water sports and spa.','stars'=>5,'location'=>'Grand Anse','price'=>250,'bus'=>30,'website'=>'https://www.tropicalsandsgrenada.com'],
    ['name'=>'Azure Bay Hotel','img'=>'hotels.images/azurebay.webp','desc'=>'Elegant hotel with panoramic sea views.','stars'=>4,'location'=>'Grand Anse','price'=>210,'bus'=>26,'website'=>'https://www.azurebaygrenada.com'],
    ['name'=>'Radisson Beach Resort','img'=>'hotels.images/Raddison.avif','desc'=>'Secluded hotel with nature trails nearby.','stars'=>4,'location'=>'Grand Anse','price'=>230,'bus'=>32,'website'=>'https://www.radissongrenada.com'],
    ['name'=>'The Blue Bay Resort','img'=>'hotels.images/Thebluebayresort.webp','desc'=>'Beachfront resort with nightlife and local cuisine.','stars'=>5,'location'=>'Grand Anse','price'=>240,'bus'=>35,'website'=>'https://www.bluebaygrenada.com'],
    ['name'=>'Calabash Hotel','img'=>'hotels.images/Calabashhotel.webp','desc'=>'Luxury boutique hotel with spa experience.','stars'=>5,'location'=>'Grand Anse','price'=>300,'bus'=>40,'website'=>'https://www.calabashgrenada.com'],
    ['name'=>'La Source Hotel','img'=>'hotels.images/LaSource.webp','desc'=>'Relaxing hotel with lush gardens.','stars'=>4,'location'=>'Grand Anse','price'=>180,'bus'=>22,'website'=>'https://www.lasourcegrenada.com'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hotels in Grenada</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<style>
/* your existing CSS remains unchanged */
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
.hotel-item { background: rgba(255,255,255,0.85); backdrop-filter:blur(10px); padding:0; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.15); position:relative; transition:0.4s; overflow:hidden; cursor:pointer; }
.hotel-item:hover { transform:translateY(-5px) scale(1.05); box-shadow:0 10px 25px rgba(0,0,0,0.25); }
.hotel-item img { width:100%; height:230px; object-fit:cover; transition:0.5s; border-radius:10px; }
.hotel-item:hover img { transform:scale(1.1); filter:brightness(80%); }
.overlay { position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); color:#fff; opacity:0; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; padding:10px; transition:0.4s; border-radius:10px; pointer-events:none; }
.hotel-item:hover .overlay { opacity:1; }
.hotel-item h3, .hotel-item p { padding:10px; margin:0; }
.hotel-item .btn { display:inline-block; padding:10px 16px; background: linear-gradient(45deg,#ff7e5f,#feb47b); color:white; text-decoration:none; border-radius:6px; font-weight:bold; margin:10px; transition:0.3s; pointer-events:auto; }
.hotel-item .btn:hover { background: linear-gradient(45deg,#feb47b,#ff7e5f); transform:translateY(-2px); }
.about-preview { width:90%; max-width:1000px; margin:40px auto; padding:20px; background: rgba(255,255,255,0.85); backdrop-filter:blur(10px); border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); text-align:center; position:relative; z-index:1; }
.about-preview a { display:inline-block; padding:10px 18px; background:#007BFF; color:white; border-radius:6px; font-weight:bold; text-decoration:none; transition:0.3s; }
.about-preview a:hover { background:#0056b3; }
@media(max-width:900px){.features-grid{grid-template-columns:repeat(2,1fr);} .hero h1{font-size:2.5rem;} }
@media(max-width:650px){.features-grid{grid-template-columns:1fr;} .hero h1{font-size:2.2rem;} }
</style>
</head>
<body>

<video class="bg-video" autoplay muted loop>
    <source src="hotels_video.mp4" type="video/mp4">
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
    <h1>Hotels in Grenada</h1>
    <p>Discover luxurious resorts, charming boutique hotels, and tropical stays. Click any image for full details and book your bus tour when logged in.</p>
</div>

<section class="about-preview">
    <h2>About Grenada Hotels</h2>
    <p>Grenada offers a wide range of accommodations, from beachfront resorts to tranquil boutique hotels. Enjoy world-class amenities, stunning views, and immersive cultural experiences that make your stay unforgettable.</p>
    <a href="about.php">Read More</a>
</section>

<h2 class="section-title">All Hotels</h2>
<div class="features-grid" data-aos="fade-up">
<?php foreach($hotels as $hotel): 
    // Build hotel details link
    $link = "hotel_details.php?name=".urlencode($hotel['name'])
          ."&img=".urlencode($hotel['img'])
          ."&desc=".urlencode($hotel['desc'])
          ."&stars=".$hotel['stars']
          ."&location=".urlencode($hotel['location'])
          ."&bus_cost=".$hotel['bus']
          ."&website=".urlencode($hotel['website']);

    // Prepare booking parameters
    $item_name = urlencode($hotel['name']);
    $item_type = urlencode('Hotel'); // Change if needed for other categories
    $item_cost = $hotel['bus'];
    $item_location = urlencode($hotel['location']);
    $item_activities = urlencode($hotel['desc']);

    $book_link = "book_tour.php?name=$item_name&type=$item_type&cost=$item_cost&location=$item_location&activities=$item_activities";
?>
<div class="hotel-item">
    <a href="<?php echo $link; ?>">
        <img src="<?php echo $hotel['img']; ?>" alt="<?php echo $hotel['name']; ?>" loading="lazy">
        <div class="overlay">
            <p>Location: <?php echo $hotel['location']; ?></p>
            <p>Stars: <?php echo $hotel['stars']; ?> ★</p>
        </div>
        <h3><?php echo $hotel['name']; ?></h3>
        <p><?php echo $hotel['desc']; ?></p>
    </a>

    <?php if($loggedIn): ?>
        <a href="<?php echo $book_link; ?>" class="btn">
            Book Tour ($<?php echo $hotel['bus']; ?> USD)
        </a>
    <?php else: ?>
        <a href="login.php?redirect=hotels" class="btn" style="background:red;">Login to Book</a>
    <?php endif; ?>
</div>
<?php endforeach; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init();
</script>
</body>
</html>
