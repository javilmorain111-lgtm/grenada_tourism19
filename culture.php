<?php
session_start();

// Culture spots array
$culture_spots = [
    [
        'id' => 'beaches',
        'name' => 'Grenada Beaches',
        'img' => 'Images/la_sagesse_beach.jpg',
        'desc' => 'Grenada is world-renowned for its pristine beaches with powdery white sands and crystal-clear waters. From Grand Anse Beach, stretching over two miles with resorts and local eateries, to the secluded Levera Beach where sea turtles nest, the beaches reflect Grenada\'s natural beauty and vibrant coastal culture. They serve as social hubs where locals and tourists enjoy music, festivals, food stalls, and water sports.'
    ],
    [
        'id' => 'hotels',
        'name' => 'Hotels & Hospitality',
        'img' => 'hotels.images/azurebay.webp',
        'desc' => 'Grenada\'s hospitality blends luxury, comfort, and authentic local charm. Visitors can stay in boutique hotels tucked in tropical gardens or beachfront resorts offering panoramic ocean views. Many establishments highlight Grenadian culture through local cuisine, craft décor, music, and community events.'
    ],
    [
        'id' => 'spices',
        'name' => 'Spices & Agriculture',
        'img' => 'Culture.images/Grenada_spices_agriculture.webp',
        'desc' => 'Known as the "Spice Isle," Grenada produces nutmeg, cinnamon, cloves, and cocoa, deeply embedded in its economy, history, and culture. Visitors can tour plantations, taste local spice-infused dishes, and participate in annual spice festivals.'
    ],
    [
        'id' => 'spicemas',
        'name' => 'Spicemas Carnival',
        'img' => 'Culture.images/grenada_spicemas.jpg',
        'desc' => 'Spicemas is Grenada\'s vibrant national carnival, celebrated every July and August. It features parades, energetic soca and calypso music, traditional Jab Jab performances, and colorful costumes.'
    ],
    [
        'id' => 'museums',
        'name' => 'Grenada Museums',
        'img' => 'Culture.images/Grenada_museum.webp',
        'desc' => 'Grenada\'s museums, including the Grenada National Museum and Fort George Museum, showcase the island\'s history from Amerindian origins to colonial times and modern culture. Exhibits feature artifacts, traditional arts, and stories that preserve the nation\'s identity.'
    ],
    [
        'id' => 'food',
        'name' => 'Food & Cuisine',
        'img' => 'Images/Food_Cuisine.webp',
        'desc' => 'Grenadian cuisine is a flavorful reflection of its diverse heritage. Signature dishes like Oil Down, Callaloo, Roti, and nutmeg-spiced desserts highlight African, Indian, and European influences. Street food, local markets, and waterfront restaurants provide opportunities to experience the island\'s rich culinary culture.'
    ],
    [
        'id' => 'arts',
        'name' => 'Music, Arts & Art Markets',
        'img' => 'Images/art_market.webp',
        'desc' => 'Grenada is a hub for music and visual arts, from calypso, soca, and reggae to local craft markets. Artisans sell handmade jewelry, textiles, carvings, and paintings that reflect the island\'s history and creative spirit.'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Culture of Grenada</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">

<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Roboto', sans-serif; }

/* Navbar */
header { background:#003d7a; position:sticky; top:0; z-index:100; display:flex; align-items:center; justify-content:space-between; padding:10px 20px; }
header .logo img { height:50px; }
nav ul { list-style:none; display:flex; gap:20px; }
nav ul li a { color:white; text-decoration:none; padding:10px 15px; font-weight:600; border-radius:6px; transition:0.3s; }
nav ul li a:hover { background:#00bcd4; color:#003d7a; }

/* Page Title */
.page-title { text-align:center; margin:80px 20px 40px; font-family:'Montserrat',sans-serif; font-size:2.5rem; color:#003d7a; }

/* Sticky side nav for culture spots */
.spot-nav {
    position: fixed;
    top: 120px;
    right: 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.spot-nav a {
    padding: 8px 12px;
    background:#007BFF;
    color:white;
    border-radius:6px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}
.spot-nav a:hover { background:#0056b3; }
@media(max-width:900px){ .spot-nav { display:none; } }

/* Culture Cards */
.culture-card {
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    gap:30px;
    margin:40px auto;
    max-width:1100px;
    background:#f8faff;
    padding:20px;
    border-radius:16px;
    box-shadow:0 6px 20px rgba(0,0,0,0.1);
    opacity:0;
    transform: translateY(30px);
    transition: all 0.6s ease-out;
}
.culture-card img { flex:1 1 450px; height:420px; object-fit:cover; border-radius:14px; transition: transform 0.3s ease; }
.culture-card img:hover { transform:scale(1.03); }
.culture-card .content { flex:1 1 500px; }
.culture-card:nth-child(even) { flex-direction:row-reverse; }
.culture-card h2 { font-family:'Montserrat',sans-serif; font-size:2rem; color:#003d7a; margin-bottom:15px; }
.culture-card p { font-size:1.1rem; line-height:1.8; color:#003d7a; }

/* Back to Top */
.btn-top { display:inline-block; margin-top:15px; padding:8px 12px; background:#007BFF; color:white; border-radius:6px; text-decoration:none; transition:0.3s; }
.btn-top:hover { background:#0056b3; }

/* Smooth scroll */
html { scroll-behavior:smooth; }

/* Responsive */
@media(max-width:900px){
    .culture-card { flex-direction:column; }
    nav ul { flex-direction:column; align-items:center; margin-bottom:10px; }
}
</style>
</head>
<body>

<!-- Navbar -->
<header>
    <div class="logo"><a href="index.php"><img src="images/grenada_logo.jpg" alt="Grenada Logo"></a></div>
    <nav>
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
</header>


<!-- Page Title -->
<h1 class="page-title">Culture of Grenada</h1>

<!-- Sticky Side Nav -->
<div class="spot-nav">
    <?php foreach($culture_spots as $spot): ?>
        <a href="#<?= $spot['id'] ?>"><?= $spot['name'] ?></a>
    <?php endforeach; ?>
</div>

<!-- Culture Cards -->
<?php foreach($culture_spots as $spot): ?>
<div class="culture-card" id="<?= $spot['id'] ?>">
    <img src="<?= $spot['img'] ?>" loading="lazy" alt="<?= htmlspecialchars($spot['name']) ?>" onerror="this.onerror=null;this.src='images/default_culture.jpg';">
    <div class="content">
        <h2><?= htmlspecialchars($spot['name']) ?></h2>
        <p><?= nl2br(htmlspecialchars($spot['desc'])) ?></p>
        <a href="#top" class="btn-top">Back to Top</a>
    </div>
</div>
<?php endforeach; ?>

<script>
// Scroll reveal animation
document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".culture-card");
    const reveal = () => {
        cards.forEach(card => {
            const rect = card.getBoundingClientRect();
            if(rect.top < window.innerHeight - 100){
                card.style.opacity = 1;
                card.style.transform = "translateY(0)";
            }
        });
    };
    window.addEventListener("scroll", reveal);
    reveal(); // initial check
});
</script>

</body>
</html>
