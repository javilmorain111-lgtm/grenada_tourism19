<?php
session_start();
include 'includes/db.php';

// Get the volcano/mountain name from URL
$name = $_GET['name'] ?? 'Unknown';

// Define volcanoes/mountains data
$locations = [
    "Underwater Volcano" => [
        "images" => [
            "Volcano.images/Kickem jenny.webp",
            "Volcano.images/volcano 2.webp",
            "Volcano.images/mountain final.webp"
        ],
        "overview" => "This underwater volcano lies off the coast of Grenada and has shaped the local marine ecosystem for centuries. Its eruptions are minor but influence the thermal activity in the Sulphur Springs.",
        "activities" => "Scuba diving, snorkeling, marine tours, photography.",
        "location" => "Off the southwest coast of Grenada",
        "best_time" => "December - April",
        "cost" => 70
    ],
    "Sulphur Springs" => [
        "images" => [
            "Volcano.images/Sulphur3.jpg",
            "Volcano.images/Sulphur2.jpg",
            "Volcano.images/Sulphur3.jpg"
        ],
        "overview" => "Sulphur Springs is the only drive-in volcano in the Caribbean. Its mineral-rich waters have been used for centuries for therapeutic purposes.",
        "activities" => "Guided tours, spa treatments, photography.",
        "location" => "Soufrière, Saint David Parish, Grenada",
        "best_time" => "All year",
        "cost" => 60
    ],
    "Mt. St. Catherine" => [
        "images" => [
            "Volcano.images/mountain1.webp",
            "Volcano.images/mountain2.webp",
            "Volcano.images/mountain3.webp"
        ],
        "overview" => "Mt. St. Catherine is Grenada's highest peak at 840 meters. It is an extinct volcano that last erupted thousands of years ago.",
        "activities" => "Hiking, bird watching, photography, nature tours.",
        "location" => "Central Grenada",
        "best_time" => "January - June",
        "cost" => 50
    ]
];

// Default if not found
$data = $locations[$name] ?? [
    "images" => ["images/default_volcano.jpg"],
    "overview" => "Information not available.",
    "activities" => "N/A",
    "location" => "N/A",
    "best_time" => "N/A",
    "cost" => 0
];

// Related locations
$related = array_filter($locations, fn($key) => $key != $name, ARRAY_FILTER_USE_KEY);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($name); ?> | Discover Grenada</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<style>
body { margin:0; font-family:'Roboto',sans-serif; background:#e0f7fa; color:#333; }
.navbar { display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background:#003d7a; flex-wrap:wrap; box-shadow:0 2px 10px rgba(0,0,0,0.2); }
.navbar .logo img { height:50px; }
.navbar ul { list-style:none; display:flex; gap:20px; flex-wrap:wrap; margin:0; padding:0; }
.navbar ul li a { color:#fff; text-decoration:none; font-weight:600; padding:8px 12px; border-radius:5px; transition:0.3s; }
.navbar ul li a:hover { background:#00bcd4; color:#003d7a; }

.hero { width:90%; max-width:1000px; margin:40px auto; text-align:center; }
.hero h1 { font-size:2.5rem; color:#003d7a; margin-bottom:10px; }
.hero p { font-size:1.2rem; color:#004c8c; }

.details-container { width:90%; max-width:1000px; margin:20px auto 50px; background:#fff; padding:30px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.2); }
.details-container img { width:100%; border-radius:12px; margin-bottom:20px; }

.details-container h3 { font-family:'Montserrat',sans-serif; color:#007BFF; margin:20px 0 10px; }
.details-container p { line-height:1.6; color:#333; margin-bottom:15px; }

.tab { display:flex; flex-wrap:wrap; margin-bottom:20px; }
.tab button { flex:1; padding:12px; cursor:pointer; border:none; background:#eee; font-weight:bold; transition:0.3s; }
.tab button.active { background:#003d7a; color:#fff; }
.tabcontent { display:none; padding:15px 0; border-top:1px solid #ccc; }

.back-btn { display:block; width:50%; max-width:220px; margin:20px auto 0; padding:14px; text-align:center; text-decoration:none; border-radius:8px; font-weight:bold; font-size:16px; background:#007BFF; color:white; transition:0.3s; text-transform:uppercase; }
.back-btn:hover { background:#0056b3; }

.related-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; width:90%; margin:40px auto; }
.related-grid .item { background:#fff; padding:10px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); text-align:center; transition:0.3s; cursor:pointer; }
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
    <p><?php echo htmlspecialchars($data['location']); ?> | Best Time: <?php echo htmlspecialchars($data['best_time']); ?></p>
</div>

<div class="details-container">
    <?php if(!empty($data['images'])): ?>
        <img src="<?php echo htmlspecialchars($data['images'][0]); ?>" alt="<?php echo htmlspecialchars($name); ?>">
    <?php endif; ?>

    <h3>Overview</h3>
    <p><?php echo htmlspecialchars($data['overview']); ?></p>

    <div class="tab">
        <button class="tablinks active" onclick="openTab(event,'Activities')">Activities</button>
        <button class="tablinks" onclick="openTab(event,'Gallery')">Gallery</button>
    </div>

    <div id="Activities" class="tabcontent" style="display:block;">
        <p><?php echo htmlspecialchars($data['activities']); ?></p>
    </div>

    <div id="Gallery" class="tabcontent">
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <?php foreach($data['images'] as $img): ?>
                <img src="<?php echo htmlspecialchars($img); ?>" style="width:30%; border-radius:8px;" alt="<?php echo htmlspecialchars($name); ?>">
            <?php endforeach; ?>
        </div>
    </div>

    <a href="volcanoes_and_mountains.php" class="back-btn">← Back to Volcanoes & Mountains</a>
</div>

<h3 style="text-align:center; color:#02457a;">Other Tours</h3>
<div class="related-grid">
<?php
foreach($related as $relName => $relData){
    $link = "volcano_mountain_details.php?name=".urlencode($relName);
    echo "<div class='item'>";
    echo "<img src='".htmlspecialchars($relData['images'][0])."' alt='".htmlspecialchars($relName)."'>";
    echo "<h4>".htmlspecialchars($relName)."</h4>";
    echo "<a href='$link' class='btn'>View</a>";
    echo "</div>";
}
?>
</div>

<script>
function openTab(evt, tabName){
    var tabcontent = document.getElementsByClassName("tabcontent");
    for(var i=0;i<tabcontent.length;i++){ tabcontent[i].style.display="none"; }
    var tablinks = document.getElementsByClassName("tablinks");
    for(var i=0;i<tablinks.length;i++){ tablinks[i].className = tablinks[i].className.replace(" active",""); }
    document.getElementById(tabName).style.display="block";
    evt.currentTarget.className += " active";
}
</script>
</body>
</html>
