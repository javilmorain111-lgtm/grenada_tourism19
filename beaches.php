<?php
session_start();

// ======= BEACHES DATA =======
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

// ======= FUNCTION TO CALCULATE TOUR COST =======
function calculate_tour_cost($base_cost, $distance_km, $people = 1){
    $transport_fee = $distance_km * 0.6; // $0.6 per km
    $total_cost = ($base_cost + $transport_fee) * $people;
    return round($total_cost);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Discover Grenada Beaches</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<style>
html, body { margin:0; padding:0; font-family:'Roboto',sans-serif; color:#333; }

/* Background Video */
.bg-video {
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    object-fit:cover;
    z-index:-1;
}

/* Navbar */
.navbar { display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background:rgba(0,61,122,0.9); flex-wrap:wrap; box-shadow:0 2px 10px rgba(0,0,0,0.1); position:relative; z-index:10; }
.navbar .logo img { height:50px; }
.navbar ul { list-style:none; display:flex; margin:0; padding:0; flex-wrap:wrap; gap:20px; }
.navbar ul li a { text-decoration:none; color:#fff; font-weight:600; padding:8px 12px; border-radius:5px; transition:0.3s; }
.navbar ul li a:hover { background:#00bcd4; color:#003d7a; }

/* Hero Section */
.hero { position:relative; height:350px; display:flex; justify-content:center; align-items:center; text-align:center; overflow:hidden; z-index:1; }
.hero h1, .hero p { color:#fff; text-shadow:2px 2px 8px rgba(0,0,0,0.6); }

/* Section titles */
.section-title { text-align:center; font-size:2rem; margin:40px 0 20px; color:#02457a; font-weight:bold; position:relative; z-index:1; }

/* Beach grid */
.features-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:25px; width:90%; margin:0 auto 50px; position:relative; z-index:1; }

/* Frosted glass effect */
.beach-item { background: rgba(255,255,255,0.85); backdrop-filter:blur(10px); padding:0; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.15); position:relative; transition:0.4s; overflow:hidden; }
.beach-item:hover { transform:translateY(-5px) scale(1.05); box-shadow:0 10px 25px rgba(0,0,0,0.25); }
.beach-item img { width:100%; height:230px; object-fit:cover; transition:0.5s; }
.beach-item:hover img { transform:scale(1.1); filter:brightness(80%); }

/* Overlay */
.overlay { position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); color:#fff; opacity:0; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; padding:10px; transition:0.4s; border-radius:10px; pointer-events:none; }
.beach-item:hover .overlay { opacity:1; }

.badge { position:absolute; top:10px; left:10px; background:#ffbf00; color:#003d7a; padding:5px 10px; border-radius:5px; font-weight:bold; font-size:0.85rem; animation: pulse 2s infinite; }
@keyframes pulse { 0%{transform:scale(1);}50%{transform:scale(1.1);}100%{transform:scale(1);} }

.beach-item h3, .beach-item p { padding:10px; margin:0; }
.beach-item .btn { display:inline-block; padding:10px 16px; background: linear-gradient(45deg,#ff7e5f,#feb47b); color:white; text-decoration:none; border-radius:6px; font-weight:bold; margin:10px; transition:0.3s; pointer-events:auto; }
.beach-item .btn:hover { background: linear-gradient(45deg,#feb47b,#ff7e5f); transform:translateY(-2px); }

/* Make whole card clickable */
.beach-link { text-decoration:none; color:inherit; display:block; }

/* About Preview */
.about-preview { width:90%; max-width:1000px; margin:40px auto; padding:20px; background: rgba(255,255,255,0.85); backdrop-filter:blur(10px); border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); text-align:center; position:relative; z-index:1; }
.about-preview a { display:inline-block; padding:10px 18px; background:#007BFF; color:white; border-radius:6px; font-weight:bold; text-decoration:none; transition:0.3s; }
.about-preview a:hover { background:#0056b3; }

/* Filter bar sticky */
.filter-bar { text-align:center; margin:20px 0; position:sticky; top:70px; z-index:5; background: rgba(255,255,255,0.85); backdrop-filter:blur(10px); padding:10px; border-radius:10px; }
.filter-bar button { padding:8px 12px; margin:0 5px; border:none; border-radius:5px; background:#003d7a; color:#fff; font-weight:bold; cursor:pointer; transition:0.3s; }
.filter-bar button:hover { background:#00bcd4; color:#003d7a; }

/* Responsive */
@media(max-width:900px){.features-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:600px){.features-grid{grid-template-columns:1fr;} }
</style>
</head>
<body>

<!-- Background Video -->
<video class="bg-video" autoplay muted loop>
    <source src="beachesvideos.mp4" type="video/mp4">
</video>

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

<!-- Hero Section -->
<div class="hero">
    <h1>Discover Grenada's Beaches</h1>
    <p>Explore the finest sandy beaches and turquoise waters</p>
</div>

<!-- About Preview Section -->
<section class="about-preview">
    <h2>About Grenada</h2>
    <p>Grenada, the Island of Spice, is a Caribbean paradise with stunning beaches, waterfalls, mountains, and rich cultural traditions. Experience the natural beauty and vibrant local life that make Grenada truly special.</p>
    <a href="about.php">Read More</a>
</section>

<!-- Filter Buttons -->
<div class="filter-bar">
    <button onclick="filterBeaches('all')">All</button>
    <button onclick="filterBeaches('family')">Family</button>
    <button onclick="filterBeaches('snorkeling')">Snorkeling</button>
    <button onclick="filterBeaches('surfing')">Surfing</button>
    <button onclick="filterBeaches('quiet')">Quiet</button>
</div>

<!-- Beach Grid -->
<h2 class="section-title">All Beaches</h2>
<div class="features-grid" data-aos="fade-up">
<?php
foreach($beaches as $beach){
    $cost = calculate_tour_cost($beach['base_cost'],$beach['distance'],1);

    $link = "beach_details.php?name=".urlencode($beach['name'])
        ."&img=".urlencode($beach['img'])
        ."&desc=".urlencode($beach['desc'])
        ."&activities=".urlencode($beach['activities'])
        ."&cost=".urlencode($cost)
        ."&location=".urlencode($beach['location'])
        ."&best_time=".urlencode($beach['best_time'])
        ."&recommended=".urlencode($beach['recommended'])
        ."&rating=".urlencode($beach['rating']);

    echo "<div class='beach-item' data-type='".$beach['type']."'>";
    if($beach['recommended']) echo "<div class='badge'>Recommended</div>";

    echo "<a href='$link' class='beach-link'>";
    echo "<img src='".htmlspecialchars($beach['img'])."' alt='".htmlspecialchars($beach['name'])."' loading='lazy'>";
    echo "<div class='overlay'><p>Best Time: ".$beach['best_time']."</p><p>Activities: ".$beach['activities']."</p></div>";
    echo "<h3>".htmlspecialchars($beach['name'])."</h3>";

    $fullStars = floor($beach['rating']);
    $halfStar = ($beach['rating'] - $fullStars) >= 0.5 ? 1 : 0;
    $emptyStars = 5 - $fullStars - $halfStar;
    $starsHtml = str_repeat('★',$fullStars) . str_repeat('☆',$emptyStars);

    echo "<p>Cost: $".htmlspecialchars($cost)." USD</p>";
    echo "<p class='beach-meta'>Distance: ".$beach['distance']." km | Rating: <span class='beach-rating'>".$starsHtml."</span> | Reviews: ".$beach['reviews']."</p>";
    echo "</a>";

    // LOGIN PROTECTION
    if(isset($_SESSION['user_id'])) {
        echo "<a href='book_tour.php?name=".urlencode($beach['name'])."&cost=".$cost."' class='btn'>Book Tour</a>";
    } else {
        echo "<a href='login.php?redirect=beaches' class='btn' style='background:red;'>Login to Book</a>";
    }

    echo "</div>";
}
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init();

// Filter beaches
function filterBeaches(type){
    let items = document.querySelectorAll('.beach-item');
    items.forEach(item => {
        if(type === 'all' || item.dataset.type === type){
            item.style.display = 'block';
            item.classList.add('aos-animate'); 
        } else {
            item.style.display = 'none';
        }
    });
}
</script>
</body>
</html>
