<?php
// Culture spots array with long, detailed descriptions
$culture_spots = [
    [
        'id' => 'beaches',
        'name' => 'Grenada Beaches',
        'img' => 'images/grenada_beaches.jpg',
        'desc' => 'Grenada is world-renowned for its pristine beaches with powdery white sands and crystal-clear waters. From Grand Anse Beach, which stretches over two miles and is lined with resorts, to the secluded Levera Beach where sea turtles nest, Grenada’s beaches blend natural beauty with cultural richness. These shores are social centers filled with local food stalls, music, festivals, and a vibrant coastal lifestyle. Visitors can swim, snorkel, or simply enjoy the sun while experiencing authentic island life.'
    ],
    [
        'id' => 'hotels',
        'name' => 'Hotels & Hospitality',
        'img' => 'images/grenada_hotels.jpg',
        'desc' => 'Grenada’s hospitality sector combines luxury with cultural authenticity. From oceanfront resorts to boutique hotels nestled in tropical gardens, accommodations showcase local cuisine, handcrafted décor, and warm community-driven service. Guests can enjoy cooking classes, local music nights, and spa experiences using local spices, making their stay both relaxing and culturally immersive.'
    ],
    [
        'id' => 'spices',
        'name' => 'Spices & Agriculture',
        'img' => 'images/Grenada_spices_agriculture.webp',
        'desc' => 'Known as the “Spice Isle,” Grenada produces nutmeg, cinnamon, cloves, and cocoa. Visitors can tour working plantations, taste local spice-infused dishes, and attend annual spice festivals. These experiences offer a deep understanding of the island’s economic, historical, and cultural connection to spice cultivation that has shaped its identity for centuries.'
    ],
    [
        'id' => 'spicemas',
        'name' => 'Spicemas Carnival',
        'img' => 'images/grenada_spicemas.jpg',
        'desc' => 'Spicemas, Grenada’s national carnival, is a spectacular cultural celebration featuring vibrant costumes, energetic soca and calypso music, and joyful street festivities. Held every July–August, it includes parades, traditional “Jab Jab” performances, and live competitions. Spicemas preserves the island’s heritage while showcasing creativity, rhythm, and social unity, making it a highlight of Grenadian culture.'
    ],
    [
        'id' => 'museums',
        'name' => 'Grenada Museums',
        'img' => 'images/Grenada_museum.webp',
        'desc' => 'Grenada’s museums, such as the Grenada National Museum and Fort George Museum, provide a window into the island’s rich history. Exhibits cover colonial history, Amerindian artifacts, and cultural art. Museums educate visitors about Grenada’s past, its struggles, and the development of its national identity, while preserving the heritage for future generations.'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Culture of Grenada</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
    /* Culture page specific styling */
    .page-title {
        text-align:center;
        margin-top:120px;
        font-family:'Montserrat',sans-serif;
        font-size:2.5rem;
        color:#003d7a;
    }
    .culture-section {
        padding:40px 20px;
        max-width:1100px;
        margin:40px auto;
        background:white;
        border-radius:16px;
        box-shadow:0 4px 15px rgba(0,0,0,0.1);
    }
    .culture-section h2 {
        font-family:'Montserrat',sans-serif;
        font-size:2rem;
        color:#003d7a;
    }
    .culture-section p {
        font-size:1.1rem;
        line-height:1.8;
        color:#003d7a;
        margin-top:15px;
    }
    .culture-section img {
        width:100%;
        height:420px;
        object-fit:cover;
        border-radius:14px;
        margin-top:20px;
    }
    html {
        scroll-behavior:smooth;
    }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<h1 class="page-title">Culture of Grenada</h1>

<?php foreach($culture_spots as $spot): ?>
<section class="culture-section" id="<?= $spot['id'] ?>">
    <h2><?= htmlspecialchars($spot['name']) ?></h2>
    <p><?= htmlspecialchars($spot['desc']) ?></p>
    <img src="<?= $spot['img'] ?>" alt="<?= htmlspecialchars($spot['name']) ?>"
         onerror="this.onerror=null;this.src='images/default_culture.jpg';">
</section>
<?php endforeach; ?>

<?php include 'footer.php'; ?>

</body>
</html>
