<?php
session_start();

// ======= WATERFALLS DATA =======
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

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Waterfalls of Grenada | Discover Grenada</title>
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

/* Waterfall grid */
.features-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:25px; width:90%; margin:0 auto 50px; position:relative; z-index:1; }

/* Frosted glass effect */
.waterfall-item { background: rgba(255,255,255,0.85); backdrop-filter:blur(10px); padding:0; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.15); position:relative; transition:0.4s; overflow:hidden; }
.waterfall-item:hover { transform:translateY(-5px) scale(1.05); box-shadow:0 10px 25px rgba(0,0,0,0.25); }
.waterfall-item img { width:100%; height:230px; object-fit:cover; transition:0.5s; }
.waterfall-item:hover img { transform:scale(1.1); filter:brightness(80%); }

/* Overlay */
.overlay { position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); color:#fff; opacity:0; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; padding:10px; transition:0.4s; border-radius:10px; pointer-events:none; }
.waterfall-item:hover .overlay { opacity:1; }

.badge { position:absolute; top:10px; left:10px; background:#ffbf00; color:#003d7a; padding:5px 10px; border-radius:5px; font-weight:bold; font-size:0.85rem; animation: pulse 2s infinite; }
@keyframes pulse { 0%{transform:scale(1);}50%{transform:scale(1.1);}100%{transform:scale(1);} }

.waterfall-item h3, .waterfall-item p { padding:10px; margin:0; }
.waterfall-item .btn { display:inline-block; padding:10px 16px; background: linear-gradient(45deg,#ff7e5f,#feb47b); color:white; text-decoration:none; border-radius:6px; font-weight:bold; margin:10px; transition:0.3s; pointer-events:auto; }
.waterfall-item .btn:hover { background: linear-gradient(45deg,#feb47b,#ff7e5f); transform:translateY(-2px); }

/* Make whole card clickable */
.waterfall-link { text-decoration:none; color:inherit; display:block; }

/* About Preview */
.about-preview { width:90%; max-width:1000px; margin:40px auto; padding:20px; background: rgba(255,255,255,0.85); backdrop-filter:blur(10px); border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); text-align:center; position:relative; z-index:1; }
.about-preview a { display:inline-block; padding:10px 18px; background:#007BFF; color:white; border-radius:6px; font-weight:bold; text-decoration:none; transition:0.3s; }
.about-preview a:hover { background:#0056b3; }

/* Responsive */
@media(max-width:900px){.features-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:600px){.features-grid{grid-template-columns:1fr;} }
</style>
</head>
<body>

<!-- Background Video -->
<video class="bg-video" autoplay muted loop>
    <source src="waterfallvideo.mp4" type="video/mp4">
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
    <h1>Discover Grenada's Waterfalls</h1>
    <p>Explore Grenada’s lush rainforests and breathtaking waterfalls for adventure, relaxation, and photography.</p>
</div>

<!-- About Preview Section -->
<section class="about-preview">
    <h2>About Grenada's Waterfalls</h2>
    <p>Grenada is home to some of the Caribbean’s most beautiful waterfalls, hidden within lush forests and tropical landscapes. From popular swimming spots to secluded nature gems, each waterfall offers a unique experience for travelers.</p>
    <a href="about.php">Read More About Grenada</a>
</section>

<!-- Waterfalls Grid -->
<h2 class="section-title">All Waterfalls</h2>
<div class="features-grid" data-aos="fade-up">
<?php
foreach($waterfalls as $fall){
    $link = "waterfall_details.php?name=".urlencode($fall['name'])
        ."&img=".urlencode($fall['img'])
        ."&desc=".urlencode($fall['desc'])
        ."&activities=".urlencode($fall['activities'])
        ."&cost=".urlencode($fall['cost'])
        ."&location=".urlencode($fall['location'])
        ."&best_time=".urlencode($fall['best_time'])
        ."&recommended=".urlencode($fall['recommended'])
        ."&rating=".urlencode($fall['rating']);

    echo "<div class='waterfall-item' data-type='".$fall['type']."'>";
    if($fall['recommended']) echo "<div class='badge'>Recommended</div>";
    echo "<a href='$link' class='waterfall-link'>";
    echo "<img src='".htmlspecialchars($fall['img'])."' alt='".htmlspecialchars($fall['name'])."' loading='lazy'>";
    echo "<div class='overlay'><p>Best Time: ".$fall['best_time']."</p><p>Activities: ".$fall['activities']."</p></div>";
    echo "<h3>".htmlspecialchars($fall['name'])."</h3>";
    echo "<p>Cost: $".htmlspecialchars($fall['cost'])." USD</p>";
    echo "</a>";

    if(isset($_SESSION['user_id'])) {
        echo "<a href='book_tour.php?name=".urlencode($fall['name'])."&cost=".$fall['cost']."' class='btn'>Book Tour</a>";
    } else {
        echo "<a href='login.php?redirect=waterfalls' class='btn' style='background:red;'>Login to Book</a>";
    }

    echo "</div>";
}
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init();
</script>
</body>
</html>
