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

// ======= GET SELECTED BEACH =======
$selectedName = $_GET['name'] ?? "";
$beach = null;
foreach($beaches as $b){
    if(strtolower($b['name']) === strtolower($selectedName)){
        $beach = $b;
        break;
    }
}
if(!$beach){
    echo "<h2>Beach not found!</h2>";
    exit;
}

// ======= CALCULATE TOUR COST =======
function calculate_tour_cost($base_cost, $distance_km, $people = 1){
    $transport_fee = $distance_km * 0.6; // $0.6 per km
    $total_cost = ($base_cost + $transport_fee) * $people;
    return round($total_cost, 2);
}
$cost = calculate_tour_cost($beach['base_cost'],$beach['distance'],1);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($beach['name']); ?> | Discover Grenada</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<style>
body { margin:0; font-family:'Roboto',sans-serif; color:#333; background:#e0f7fa; }
.navbar { display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background:#003d7a; flex-wrap:wrap; box-shadow:0 2px 10px rgba(0,0,0,0.2); }
.navbar .logo img { height:40px; max-width:100%; }
.navbar ul { list-style:none; display:flex; margin:0; padding:0; gap:20px; flex-wrap:wrap; }
.navbar ul li a { text-decoration:none; color:#fff; font-weight:600; padding:8px 12px; border-radius:5px; transition:0.3s; }
.navbar ul li a:hover { background:#00bcd4; color:#003d7a; }

.hero { width:90%; max-width:1000px; margin:40px auto; text-align:center; }
.hero h1 { color:#003d7a; font-size:2.5rem; margin-bottom:10px; }
.hero p { color:#004c8c; font-size:1.2rem; }

.details-container { width:90%; max-width:1000px; margin:20px auto 50px; background:#fff; padding:30px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.2); }
.details-container img { width:100%; border-radius:12px; margin-bottom:20px; }
.details-container h3 { font-family:'Montserrat',sans-serif; color:#007BFF; margin-top:20px; margin-bottom:10px; font-size:1.5rem; }
.details-container p { font-size:1rem; line-height:1.6; color:#333; margin-bottom:15px; }

.book-btn, .back-btn { display:block; width:50%; max-width:220px; margin:20px auto 0; padding:14px; text-align:center; text-decoration:none; border-radius:8px; font-weight:bold; font-size:16px; transition:0.3s; text-transform:uppercase; }
.book-btn { background: linear-gradient(45deg,#ff7e5f,#feb47b); color:white; }
.book-btn:hover { background: linear-gradient(45deg,#feb47b,#ff7e5f); }
.back-btn { background:#007BFF; color:white; }
.back-btn:hover { background:#0056b3; }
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
    <h1><?php echo htmlspecialchars($beach['name']); ?></h1>
    <p><?php echo htmlspecialchars($beach['location']); ?> | Best Time: <?php echo htmlspecialchars($beach['best_time']); ?></p>
</div>

<div class="details-container">
    <img src="<?php echo htmlspecialchars($beach['img']); ?>" alt="<?php echo htmlspecialchars($beach['name']); ?>">

    <h3>Overview</h3>
    <p><?php echo htmlspecialchars($beach['desc']); ?></p>

    <h3>Activities</h3>
    <p><?php echo htmlspecialchars($beach['activities']); ?></p>

    <h3>Tour Info</h3>
    <p><strong>Cost:</strong> $<?php echo $cost; ?> USD</p>
    <p><strong>Distance from main city:</strong> <?php echo $beach['distance']; ?> km</p>
    <p><strong>Rating:</strong> <?php
        $fullStars = floor($beach['rating']);
        $halfStar = ($beach['rating'] - $fullStars >= 0.5) ? 1 : 0;
        $emptyStars = 5 - $fullStars - $halfStar;
        echo str_repeat('★',$fullStars).str_repeat('☆',$emptyStars);
        echo " (".$beach['reviews']." reviews)";
    ?></p>

    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="book_tour.php?tour=<?php echo urlencode($beach['name']); ?>&cost=<?php echo urlencode($cost); ?>" class="book-btn">Book This Tour</a>
    <?php else: ?>
        <a class="book-btn" onclick="alert('Please login to book this tour!')">Login to Book Tour</a>
    <?php endif; ?>

    <a href="beaches.php" class="back-btn">← Back to Beaches</a>
</div>

</body>
</html>
