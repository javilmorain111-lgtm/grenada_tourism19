<?php
session_start();
$loggedIn = isset($_SESSION['user_email']); // check if logged in

// Get waterfall details from URL
$name = $_GET['name'] ?? "Waterfall";
$img = $_GET['img'] ?? "images/default_waterfall.jpg";
$desc = $_GET['desc'] ?? "No description available.";
$activities = $_GET['activities'] ?? "No activities information available.";
$cost = $_GET['cost'] ?? "0";
$location = $_GET['location'] ?? "Grenada, Caribbean";
$best_time = $_GET['best_time'] ?? "All year round";
$height = $_GET['height'] ?? "Unknown";

// Related waterfalls
$waterfalls = [
    ['name'=>'Annandale Waterfall','img'=>'images/annandale_waterfall.jpg'],
    ['name'=>'Tufton Waterfall','img'=>'images/tufton_waterfall.jpg'],
    ['name'=>'Seven Sisters Waterfall','img'=>'images/seven_sisters_waterfall.jpg'],
    ['name'=>'Honeymoon Waterfall','img'=>'images/honeymoon_waterfall.webp'],
    ['name'=>'Fountain Bleu Waterfall','img'=>'images/fountain_bleu_waterfall.webp'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($name); ?> | Discover Grenada</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<style>
body { margin:0; font-family:'Roboto',sans-serif; color:#333; background:#e0f7fa; }

.navbar { display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background:#003d7a; flex-wrap:wrap; box-shadow:0 2px 10px rgba(0,0,0,0.2); }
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

.extra-info { background:#e0f2f7; padding:15px 20px; border-radius:8px; margin-top:20px; font-size:0.95rem; color:#004c60; }

.tab { display:flex; flex-wrap:wrap; margin-bottom:20px; }
.tab button { flex:1; padding:12px; cursor:pointer; border:none; background:#eee; font-weight:bold; transition:0.3s; }
.tab button.active { background:#003d7a; color:#fff; }
.tabcontent { display:none; padding:15px 0; border-top:1px solid #ccc; }

.book-btn, .back-btn { display:block; width:50%; max-width:220px; margin:20px auto 0; padding:14px; text-align:center; text-decoration:none; border-radius:8px; font-weight:bold; font-size:16px; transition:0.3s; text-transform:uppercase; }
.book-btn { background: linear-gradient(45deg,#ff7e5f,#feb47b); color:white; }
.book-btn:hover { background: linear-gradient(45deg,#feb47b,#ff7e5f); }
.book-btn.red { background: linear-gradient(45deg,#ff4d4d,#ff1a1a); } /* RED for login */
.book-btn.red:hover { background: linear-gradient(45deg,#ff1a1a,#ff4d4d); }
.back-btn { background:#007BFF; color:white; }
.back-btn:hover { background:#0056b3; }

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
    <p><?php echo htmlspecialchars($location); ?> | Best Time: <?php echo htmlspecialchars($best_time); ?></p>
</div>

<div class="details-container">
    <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($name); ?>">

    <h3>Overview</h3>
    <p><?php echo htmlspecialchars($desc); ?></p>

    <div class="extra-info">
        <p><strong>Location:</strong> <?php echo htmlspecialchars($location); ?></p>
        <p><strong>Height:</strong> <?php echo htmlspecialchars($height); ?></p>
        <p><strong>Best Time to Visit:</strong> <?php echo htmlspecialchars($best_time); ?></p>
        <p><strong>Cost:</strong> $<?php echo htmlspecialchars($cost); ?> USD</p>
    </div>

    <div class="tab">
        <button class="tablinks active" onclick="openTab(event,'Activities')">Activities</button>
        <button class="tablinks" onclick="openTab(event,'Share')">Share</button>
    </div>

    <div id="Activities" class="tabcontent" style="display:block;">
        <p><?php echo htmlspecialchars($activities); ?></p>
    </div>

    <div id="Share" class="tabcontent">
        <div class="share-buttons" style="display:flex; justify-content:center; gap:20px; margin-top:15px;">
            <a href="https://wa.me/?text=<?php echo urlencode($name.' in Grenada!'); ?>" target="_blank">WhatsApp</a>
            <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($name.' in Grenada!'); ?>" target="_blank">Twitter</a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" target="_blank">Facebook</a>
        </div>
    </div>

    <?php if($loggedIn): ?>
        <a href="book_tour.php?tour=<?php echo urlencode($name); ?>&cost=<?php echo urlencode($cost); ?>&img=<?php echo urlencode($img); ?>" class="book-btn">Book This Tour</a>
    <?php else: ?>
        <a class="book-btn red" onclick="alert('Please login to book this tour!')">Login to Book Tour</a>
    <?php endif; ?>

    <a href="waterfalls.php" class="back-btn">← Back to Waterfalls</a>
</div>

<h3 style="text-align:center; color:#02457a;">Other Waterfalls</h3>
<div class="related-grid">
<?php
foreach($waterfalls as $w){
    if($w['name'] != $name){
        $link = "waterfall_details.php?name=".urlencode($w['name'])."&img=".urlencode($w['img'])."&desc=".urlencode($desc)."&activities=".urlencode($activities)."&cost=".urlencode($cost)."&location=".urlencode($location)."&best_time=".urlencode($best_time)."&height=".urlencode($height);
        echo "<div class='item' onclick=\"window.location.href='$link'\">";
        echo "<img src='".$w['img']."' alt='".$w['name']."'>";
        echo "<h4>".$w['name']."</h4>";
        echo "<a href='$link' class='btn'>View</a>";
        echo "</div>";
    }
}
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init();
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
