<?php
session_start();

// Simulate logged in for now
$loggedIn = true;

// ======= HOTELS =======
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

// ======= BEACHES =======
$beaches = [
    ['name'=>'Grand Anse','img'=>'images/grand_anse_beach.jpg','desc'=>"Grenada's most iconic 2-mile white sand beach with calm turquoise waters and beautiful views.", 'activities'=>"Swimming, sunbathing, photography, local food stalls, beach volleyball.", 'base_cost'=>20,'distance'=>5,'location'=>'Grand Anse, Grenada','best_time'=>'Nov-Jun','recommended'=>1,'type'=>'family','rating'=>4.8,'reviews'=>120],
    ['name'=>'Morne Rouge','img'=>'images/morne_rouge_beach.jpg','desc'=>"A quiet, peaceful cove with soft sand and ultra–calm waters, perfect for snorkeling.", 'activities'=>"Snorkeling, swimming, relaxation, small picnics.", 'base_cost'=>15,'distance'=>8,'location'=>'Morne Rouge, Grenada','best_time'=>'Dec-May','recommended'=>0,'type'=>'snorkeling','rating'=>4.5,'reviews'=>80],
    ['name'=>'Bathway','img'=>'images/bathway_beach.jpg','desc'=>"Golden sand, a natural rock pool, and one of the most popular local beaches in the north.", 'activities'=>"Swimming, sunbathing, snorkeling, beach games.", 'base_cost'=>18,'distance'=>25,'location'=>'Bathway, Grenada','best_time'=>'All year','recommended'=>1,'type'=>'family','rating'=>4.6,'reviews'=>95],
    ['name'=>'La Sagesse','img'=>'images/la_sagesse_beach.jpg','desc'=>"A quiet bay surrounded by nature; peaceful swimming with scenic golden sand.", 'activities'=>"Swimming, kayaking, bird watching, photography.", 'base_cost'=>22,'distance'=>15,'location'=>'La Sagesse, Grenada','best_time'=>'Nov-May','recommended'=>0,'type'=>'quiet','rating'=>4.4,'reviews'=>70],
    ['name'=>'Dr Grooms','img'=>'images/dr_grooms_beach.jpg','desc'=>"A relaxing golden-sand beach near the airport, loved for calm waters and privacy.", 'activities'=>"Swimming, sunbathing, family outings, beach picnics.", 'base_cost'=>20,'distance'=>3,'location'=>'Near Maurice Bishop Airport, Grenada','best_time'=>'All year','recommended'=>0,'type'=>'family','rating'=>4.3,'reviews'=>60],
    ['name'=>'Grand Mal','img'=>'images/grand_mal_beach.webp','desc'=>"Beautiful, less-developed beach ideal for swimming, sunbathing, and calm relaxation.", 'activities'=>"Surfing, swimming, beach walks, photography.", 'base_cost'=>18,'distance'=>20,'location'=>'Grand Mal, Grenada','best_time'=>'Nov-Jun','recommended'=>1,'type'=>'surfing','rating'=>4.5,'reviews'=>85],
    ['name'=>'Levera','img'=>'images/levera_beach.webp','desc'=>"Stunning natural coastline with sand dunes and Atlantic views inside Levera National Park.", 'activities'=>"Hiking, bird watching, swimming, beach walks.", 'base_cost'=>25,'distance'=>45,'location'=>'Levera National Park, Grenada','best_time'=>'Dec-May','recommended'=>0,'type'=>'quiet','rating'=>4.6,'reviews'=>40],
    ['name'=>'Ratton','img'=>'images/ratton_beach.png','desc'=>"A peaceful northern beach great for snorkeling and quiet relaxation among nature.", 'activities'=>"Snorkeling, swimming, relaxing, photography.", 'base_cost'=>20,'distance'=>40,'location'=>'Northern Grenada','best_time'=>'All year','recommended'=>0,'type'=>'snorkeling','rating'=>4.3,'reviews'=>35],
    ['name'=>'Telescope','img'=>'images/telescope_beach.webp','desc'=>"A calm, serene southwestern beach perfect for swimming, sunbathing, and scenic views.", 'activities'=>"Swimming, sunbathing, snorkeling, picnics.", 'base_cost'=>30,'distance'=>50,'location'=>'Southwest Grenada','best_time'=>'Nov-May','recommended'=>0,'type'=>'quiet','rating'=>4.2,'reviews'=>25]
];


// ======= WATERFALLS =======
$waterfalls = [
    ['name'=>'Annandale Waterfall','img'=>'images/annandale_waterfall.jpg','desc'=>"One of Grenada's most famous waterfalls, surrounded by lush greenery. Perfect for swimming and photography.", 'activities'=>"Swimming, photography, hiking nearby trails.", 'cost'=>50,'location'=>'St. George\'s, Grenada','best_time'=>'Nov-Jun','recommended'=>1,'type'=>'popular','rating'=>4.8,'reviews'=>120],
    ['name'=>'Tufton Waterfall','img'=>'images/tufton_waterfall.jpg','desc'=>"A scenic waterfall with cascading waters, ideal for a quiet day surrounded by nature.", 'activities'=>"Hiking, swimming, nature photography.", 'cost'=>45,'location'=>'St. John, Grenada','best_time'=>'Dec-May','recommended'=>0,'type'=>'quiet','rating'=>4.5,'reviews'=>80],
    ['name'=>'Seven Sisters Waterfall','img'=>'images/seven_sisters_waterfall.jpg','desc'=>"A stunning series of waterfalls in the rainforest, offering multiple swimming spots.", 'activities'=>"Swimming, guided tours, photography.", 'cost'=>60,'location'=>'St. Mark, Grenada','best_time'=>'Nov-Jun','recommended'=>1,'type'=>'popular','rating'=>4.9,'reviews'=>90],
    ['name'=>'Honeymoon Waterfall','img'=>'images/honeymoon_waterfall.webp','desc'=>"A romantic, secluded waterfall perfect for couples and quiet reflection.", 'activities'=>"Swimming, picnics, photography.", 'cost'=>50,'location'=>'St. Andrew, Grenada','best_time'=>'Dec-May','recommended'=>0,'type'=>'romantic','rating'=>4.6,'reviews'=>60],
    ['name'=>'Fountain Bleu Waterfall','img'=>'images/fountain_bleu_waterfall.webp','desc'=>"Beautiful cascading water with turquoise pools, perfect for swimming and relaxing.", 'activities'=>"Swimming, nature walks, photography.", 'cost'=>55,'location'=>'St. David, Grenada','best_time'=>'Nov-Jun','recommended'=>0,'type'=>'popular','rating'=>4.7,'reviews'=>70],
    ['name'=>'Concord Waterfall','img'=>'images/concord_waterfall.jpg','desc'=>"A hidden gem with natural pools, offering a refreshing experience in a serene environment.", 'activities'=>"Swimming, hiking, photography.", 'cost'=>45,'location'=>'St. John, Grenada','best_time'=>'All year','recommended'=>0,'type'=>'quiet','rating'=>4.5,'reviews'=>40],
    ['name'=>'Au Coin Waterfall','img'=>'images/au_coin_waterfall.webp','desc'=>"A scenic waterfall tucked away in the forest, perfect for nature lovers and adventurers.", 'activities'=>"Hiking, swimming, bird watching.", 'cost'=>50,'location'=>'St. Andrew, Grenada','best_time'=>'Nov-May','recommended'=>0,'type'=>'quiet','rating'=>4.6,'reviews'=>55],
    ['name'=>'Paracalet Waterfall','img'=>'images/paracalet_waterfall.webp','desc'=>"A hidden treasure with beautiful pools and natural surroundings, great for swimming and exploring.", 'activities'=>"Swimming, picnics, photography.", 'cost'=>50,'location'=>'St. David, Grenada','best_time'=>'Dec-May','recommended'=>0,'type'=>'popular','rating'=>4.7,'reviews'=>65],
    ['name'=>'Adelphi Waterfall','img'=>'images/adelphi_waterfall.jpg','desc'=>"A breathtaking waterfall offering calm swimming pools and picturesque scenery.", 'activities'=>"Swimming, nature walks, photography.", 'cost'=>60,'location'=>'St. George, Grenada','best_time'=>'Nov-Jun','recommended'=>1,'type'=>'popular','rating'=>4.8,'reviews'=>80],
];

// ======= VOLCANOES & MOUNTAINS =======
$volcanoes = [
    ['name'=>'Underwater Volcano','img'=>'Volcano.images/Main volcano image.webp','desc'=>'Explore the underwater volcano affecting Sulphur Springs.','type'=>'volcano','bus_cost'=>30],
    ['name'=>'Sulphur Springs','img'=>'Volcano.images/MAinsulphurspring image.webp','desc'=>'Natural thermal area influenced by volcanic activity.','type'=>'volcano','bus_cost'=>25],
    ['name'=>'Mt. St. Catherine','img'=>'Volcano.images/Mainmountain.webp','desc'=>'Highest peak in Grenada with breathtaking views.','type'=>'mountain','bus_cost'=>35],
];

// ======= FUNCTIONS =======
function calculate_tour_cost($base_cost, $distance_km, $people = 1){
    $transport_fee = $distance_km * 0.6; 
    return round(($base_cost + $transport_fee) * $people);
}

// ======= MERGE ALL TOURS =======
$tours = [];

// Hotels
foreach($hotels as $h){
    $tours[] = [
        'name'=>$h['name'],
        'type'=>'hotel',
        'img'=>$h['img'],
        'desc'=>$h['desc'],
        'location'=>$h['location'],
        'cost'=>$h['bus'],
        'activities'=>"Stay at the hotel and enjoy amenities.",
        'rating'=>$h['stars'] // add this!
    ];
}


// Beaches
foreach($beaches as $b){
    $cost = calculate_tour_cost($b['base_cost'], $b['distance']);
    $tours[] = [
        'name'=>$b['name'],
        'type'=>'beach',
        'img'=>$b['img'],
        'desc'=>$b['desc'],
        'location'=>$b['location'],
        'cost'=>$cost,
        'activities'=>$b['activities']
    ];
}

// Waterfalls
foreach($waterfalls as $w){
    $tours[] = [
        'name'=>$w['name'],
        'type'=>'waterfall',
        'img'=>$w['img'],
        'desc'=>$w['desc'],
        'location'=>$w['location'],
        'cost'=>$w['cost'],
        'activities'=>$w['activities']
    ];
}

// Volcanoes & Mountains
foreach($volcanoes as $v){
    $tours[] = [
        'name'=>$v['name'],
        'type'=>$v['type'],
        'img'=>$v['img'],
        'desc'=>$v['desc'],
        'location'=>"Grenada",
        'cost'=>$v['bus_cost'],
        'activities'=>"Explore this ".$v['type']
    ];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Grenada Tours</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<style>
/* KEEP your original tours page CSS here */
html, body { margin:0; padding:0; font-family:'Roboto',sans-serif; color:#333; }
.navbar { display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background:rgba(0,61,122,0.9); flex-wrap:wrap; box-shadow:0 2px 10px rgba(0,0,0,0.1); position:relative; z-index:10; }
.navbar .logo img { height:50px; }
.navbar ul { list-style:none; display:flex; margin:0; padding:0; flex-wrap:wrap; gap:20px; }
.navbar ul li a { text-decoration:none; color:#fff; font-weight:600; padding:8px 12px; border-radius:5px; transition:0.3s; }
.navbar ul li a:hover { background:#00bcd4; color:#003d7a; }
.hero { position:relative; height:350px; display:flex; justify-content:center; align-items:center; text-align:center; background:url('images/tours_hero.jpg') center/cover no-repeat; }
.hero h1, .hero p { color:#fff; text-shadow:2px 2px 8px rgba(0,0,0,0.6); }
.section-title { text-align:center; font-size:2rem; margin:40px 0 20px; color:#02457a; font-weight:bold; position:relative; }
.filter-bar { text-align:center; margin:20px 0; }
.filter-bar button { padding:8px 12px; margin:0 5px; border:none; border-radius:5px; background:#003d7a; color:#fff; font-weight:bold; cursor:pointer; transition:0.3s; }
.filter-bar button:hover { background:#00bcd4; color:#003d7a; }
.features-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(300px,1fr)); gap:25px; width:90%; max-width:1200px; margin:0 auto 50px; }
.card { background: rgba(255,255,255,0.9); backdrop-filter:blur(10px); border-radius:12px; overflow:hidden; box-shadow:0 6px 20px rgba(0,0,0,0.15); transition:0.3s; position:relative; }
.card:hover { transform:translateY(-5px) scale(1.02); box-shadow:0 10px 25px rgba(0,0,0,0.25); }
.card img { width:100%; height:230px; object-fit:cover; transition:0.5s; }
.card:hover img { transform:scale(1.05); filter:brightness(90%); }
.card h3 { font-family:'Montserrat',sans-serif; font-size:1.5rem; color:#003d7a; padding:15px 20px 5px; margin:0; }
.card p { padding:0 20px 15px 20px; font-size:0.95rem; color:#555; margin:0; }
.card .btn { display:inline-block; padding:10px 16px; background: linear-gradient(45deg,#ff7e5f,#feb47b); color:white; text-decoration:none; border-radius:6px; font-weight:bold; margin:10px 20px 20px; transition:0.3s; }
.card .btn:hover { background: linear-gradient(45deg,#feb47b,#ff7e5f); transform:translateY(-2px); }
.badge { position:absolute; top:10px; left:10px; background:#ffbf00; color:#003d7a; padding:5px 10px; border-radius:5px; font-weight:bold; font-size:0.85rem; animation: pulse 2s infinite; }
@keyframes pulse { 0%{transform:scale(1);}50%{transform:scale(1.1);}100%{transform:scale(1);} }
@media(max-width:900px){.features-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:650px){.features-grid{grid-template-columns:1fr;} }/* Type Badges */
.card .type-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #003d7a;
    color: #fff;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 0.85rem;
    font-weight: bold;
    text-transform: uppercase;
}


/* Active filter button style */
.filter-bar button.active {
    background:#00bcd4;
    color:#003d7a;
}
.card p.stars {
    color: #ffbf00;
    font-size: 1rem;
    margin-bottom: 10px;
}
.hero {
    position: relative;
    height: 350px;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    overflow: hidden;
}

.hero-video {
    position: absolute;
    top: 50%;
    left: 50%;
    min-width: 100%;
    min-height: 100%;
    width: auto;
    height: auto;
    z-index: 0;
    transform: translate(-50%, -50%);
    object-fit: cover;
}

.hero-overlay {
    position: relative;
    z-index: 1;
    color: #fff;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
}

</style>
</head>
<body>

<!-- Navbar -->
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

<!-- Hero -->
<!-- Hero with background video -->
<div class="hero">
    <video autoplay muted loop playsinline class="hero-video">
        <source src="tours_video.mp4" type="video/mp4">

        Your browser does not support the video tag.
    </video>
    <div class="hero-overlay">
        <h1>Discover All Grenada Tours</h1>
        <p>Browse hotels, beaches, waterfalls, volcanoes & mountains with booking options.</p>
    </div>
</div>

</div>
<!-- Explore by Category Links -->
<div class="explore-categories" style="text-align:center; margin:40px auto; padding:25px; border:2px solid #003d7a; border-radius:12px; max-width:900px; background:rgba(255,255,255,0.95);">
    <p style="font-family:'Roboto',sans-serif; color:#555; font-size:1rem; margin-bottom:10px;">Plan your adventure! Explore our top destinations by category:</p>
    <h2 style="font-family:'Montserrat',sans-serif; color:#02457a; font-weight:bold; margin-bottom:20px;">Explore by Category</h2>
    <div style="display:flex; justify-content:center; flex-wrap:wrap; gap:15px;">
        <a href="hotels.php" class="btn">Hotels</a>
        <a href="beaches.php" class="btn">Beaches</a>
        <a href="waterfalls.php" class="btn">Waterfalls</a>
        <a href="volcanoes_and_mountains.php" class="btn">Volcanoes & Mountains</a>
    </div>
</div>

<!-- Filter Buttons -->
<div class="filter-bar">
    <button onclick="filterAll('all')">All</button>
    <button onclick="filterAll('hotel')">Hotels</button>
    <button onclick="filterAll('beach')">Beaches</button>
    <button onclick="filterAll('waterfall')">Waterfalls</button>
    <button onclick="filterAll('volcano')">Volcanoes</button>
    <button onclick="filterAll('mountain')">Mountains</button>
</div>

<!-- Tours Grid -->
<div class="features-grid" data-aos="fade-up">
<div class="features-grid" data-aos="fade-up">
<?php

foreach($tours as $tour){
    echo "<div class='card' data-type='{$tour['type']}'>";

    // Image
    echo "<img src='{$tour['img']}' alt='{$tour['name']}'>";

    // Recommended/Popular badge
    if(isset($tour['recommended']) && $tour['recommended']){
        echo "<div class='badge popular-badge'>Recommended</div>";
    }

    // Type badge
    echo "<div class='type-badge'>".ucfirst($tour['type'])."</div>";

    // Name and description
    echo "<h3>{$tour['name']}</h3>";
    echo "<p>{$tour['desc']}</p>";

    // Star rating (only for beaches, waterfalls, volcanoes, optional for hotels)
    if(isset($tour['rating'])){
        $fullStars = floor($tour['rating']); // full stars
        $halfStar = ($tour['rating'] - $fullStars) >= 0.5 ? 1 : 0;
        $emptyStars = 5 - $fullStars - $halfStar;

        echo "<p>";
        for($i=0;$i<$fullStars;$i++) echo "★";
        if($halfStar) echo "☆"; // half star (optional styling)
        for($i=0;$i<$emptyStars;$i++) echo "☆";
        echo " ({$tour['rating']})</p>";
    }

    // Book button
    if($loggedIn){
        $book_link = "book_tour.php?name=".urlencode($tour['name'])."&type=".urlencode($tour['type'])."&cost=".$tour['cost']."&location=".urlencode($tour['location'])."&activities=".urlencode($tour['activities']);
        echo "<a href='$book_link' class='btn'>Book ($".$tour['cost'].")</a>";
    } else{
        echo "<a href='login.php?redirect=tours' class='btn' style='background:red;'>Login to Book</a>";
    }

    echo "</div>";
}
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init();

function filterAll(type){
    const cards = document.querySelectorAll('.features-grid .card');
    cards.forEach(card => {
        if(type === 'all' || card.getAttribute('data-type') === type){
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

</body>
</html>
