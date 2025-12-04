<?php
// Dynamic Fun Facts
$fun_facts = [
    ['icon'=>'🌿','title'=>'Spice Production','desc'=>'Grenada produces over 80% of the world\'s nutmeg.'],
    ['icon'=>'🎉','title'=>'Spicemas Carnival','desc'=>'Annual festival with music, dance, and costumes.'],
    ['icon'=>'🏖️','title'=>'Pristine Beaches','desc'=>'Home to Grand Anse, Levera, and other stunning beaches.'],
    ['icon'=>'🌊','title'=>'Waterfalls & Nature','desc'=>'River Antoine Rum Estate, Concord Falls, and lush rainforests.']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Grenada</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<style>
/* Reset & body */
* { margin:0; padding:0; box-sizing:border-box; font-family:'Roboto', sans-serif; }
body { background:#f2f7ff; color:#003d7a; scroll-behavior:smooth; }

/* Navbar */
header { background:#003d7a; position:sticky; top:0; z-index:100; }
header .logo img { height:50px; margin:10px 20px; vertical-align:middle; }
nav ul { list-style:none; display:flex; justify-content:flex-end; gap:20px; margin-right:20px; }
nav ul li a { color:white; text-decoration:none; padding:10px 15px; transition:0.3s; font-weight:600; }
nav ul li a:hover { background:#00bcd4; border-radius:6px; color:#003d7a; }

/* Hero section */
.hero { width:100%; height:400px; background:url('Images/grenada_hero.jpg') center/cover no-repeat; display:flex; justify-content:center; align-items:center; text-align:center; color:white; }
.hero h1 { font-family:'Montserrat',sans-serif; font-size:3rem; background:rgba(0,0,0,0.4); padding:20px; border-radius:10px; }

/* Container */
.container { width:90%; max-width:1100px; margin:50px auto; }

/* About section */
.about-section { display:flex; flex-wrap:wrap; align-items:center; gap:30px; margin-bottom:50px; }
.about-section img { flex:1 1 450px; border-radius:12px; height:350px; object-fit:cover; box-shadow:0 4px 12px rgba(0,0,0,0.15); }
.about-section .text { flex:1 1 500px; }
.about-section .text h2 { font-family:'Montserrat',sans-serif; font-size:2rem; margin-bottom:15px; color:#003d7a; }
.about-section .text p { font-size:1.1rem; line-height:1.8; }

/* Cards section */
.cards { display:flex; flex-wrap:wrap; gap:20px; margin-bottom:50px; }
.card { flex:1 1 calc(50% - 20px); background:white; padding:20px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); transition:transform 0.3s; }
.card:hover { transform:translateY(-5px); }
.card img { width:100%; height:200px; object-fit:cover; border-radius:10px; margin-bottom:15px; }
.card h3 { font-family:'Montserrat',sans-serif; font-size:1.4rem; margin-bottom:10px; color:#003d7a; }
.card p { font-size:1rem; line-height:1.5; color:#333; }

/* Fun facts */
.fun-facts { display:flex; flex-wrap:wrap; gap:20px; margin-bottom:50px; }
.fact { flex:1 1 calc(25% - 20px); background:#e0f2f7; padding:20px; border-radius:12px; text-align:center; transition:transform 0.3s; }
.fact:hover { transform:translateY(-5px); }
.fact span { font-size:2rem; display:block; margin-bottom:10px; transition: transform 0.3s; }
.fact:hover span { transform: scale(1.3); }
.fact h4 { font-family:'Montserrat',sans-serif; margin-bottom:10px; color:#003d7a; }

/* Collapsible History & Culture */
.collapsible { background:#007BFF; color:white; cursor:pointer; padding:12px; width:100%; border:none; text-align:left; outline:none; font-size:1rem; border-radius:6px; margin-top:25px; transition:0.3s; }
.collapsible:hover { background:#0056b3; }
.content { padding:0 18px; max-height:0; overflow:hidden; transition:max-height 0.3s ease; background:#e0f7ff; border-radius:6px; margin-bottom:10px; }

/* Call to action */
.cta { text-align:center; margin-bottom:50px; }
.cta a { display:inline-block; padding:15px 30px; background:#007BFF; color:white; text-decoration:none; border-radius:10px; font-weight:bold; transition:0.3s; box-shadow:0 5px 15px rgba(0,0,0,0.2); }
.cta a:hover { background:#0056b3; transform: translateY(-3px); box-shadow:0 8px 20px rgba(0,0,0,0.3); }

/* Responsive */
@media(max-width:900px){ 
    .about-section { flex-direction:column; } 
    .cards { flex-direction:column; } 
    .card, .fact { flex:1 1 100%; } 
}
.contact-highlight {
    display:inline-block;
    margin-top:25px;
    padding:18px 35px;
    background:linear-gradient(135deg, #ff9800, #ff5722);
    color:white;
    font-size:1.2rem;
    font-weight:700;
    text-decoration:none;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.25);
    transition:0.3s ease;
}

.contact-highlight:hover {
    background:linear-gradient(135deg, #ffb74d, #e64a19);
    transform:translateY(-4px) scale(1.03);
    box-shadow:0 10px 25px rgba(0,0,0,0.35);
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

<!-- Hero -->
<section class="hero">
    <h1>Discover Grenada: Island of Spice & Culture</h1>
</section>

<div class="container">

    <!-- About Island -->
    <section class="about-section">
        <img src="Images/grenada_img.webp" alt="Grenada Overview">
        <div class="text">
            <h2>About Grenada</h2>
            <p>Grenada, known as the "Spice Isle," is a Caribbean gem famed for its lush landscapes, pristine beaches, waterfalls, and rich cultural heritage. With a warm climate, vibrant festivals, and friendly locals, Grenada offers an unforgettable experience for visitors seeking both relaxation and adventure.</p>
        </div>
    </section>
<!-- About Us Section -->
<section class="about-section" style="margin-top:50px;">
    <img src="Images/tours_bus.webp" alt="Our Tour Bus">
    <div class="text">
        <h2>About Us</h2>
        <p>
            At <strong>Grenada Adventures Tours</strong>, we are passionate about sharing the
            beauty, culture, and rich history of the Spice Isle. What began as a small local
            tour service has grown into a trusted tourism partner for visitors from around
            the world. Our mission is simple — to provide safe, exciting, and unforgettable
            experiences as you explore the heart of Grenada.
        </p>

        <p>
            Our journey started over a decade ago with one bus, one driver, and a love for
            showing people the hidden gems of our island. Today, we operate a small fleet of
            comfortable, air-conditioned buses designed for sightseeing, group tours, and
            private island experiences. Each bus is equipped with modern amenities to ensure
            your comfort as you explore beaches, waterfalls, mountains, and historic sites.
        </p>

        <p>
            Our team consists of trained local guides who bring the island to life through
            stories, history, and cultural insight. Whether you’re here for adventure,
            relaxation, or education, we take pride in offering tours that highlight the true
            spirit of Grenada — its people, its natural beauty, and its vibrant heritage.
        </p>

        <p>
            We are committed to excellence, safety, and warm Grenadian hospitality. Thank you
            for choosing us to be part of your journey. We look forward to making your trip
            unforgettable.
        </p>
    </div>
</section>

    <!-- Why Visit -->
    <section class="cards">
        <div class="card">
            <img src="Images/telescope_beach.webp" alt="Beaches">
            <h3>Stunning Beaches</h3>
            <p>Relax on powdery white sands, snorkel in crystal-clear waters, and enjoy world-class sunsets.</p>
        </div>
        <div class="card">
            <img src="Images/honeymoon_waterfall.webp" alt="Waterfalls">
            <h3>Lush Waterfalls & Nature</h3>
            <p>Explore hidden waterfalls, hiking trails, and the island’s tropical rainforests.</p>
        </div>
        <div class="card">
            <img src="Culture.images/Grenada_spices_agriculture.webp" alt="Spices">
            <h3>Spices & Agriculture</h3>
            <p>Tour nutmeg and cocoa plantations and taste the flavors of Grenada’s rich agricultural heritage.</p>
        </div>
        <div class="card">
            <img src="Culture.images/jabjab.webp" alt="Culture">
            <h3>Culture & Festivals</h3>
            <p>Experience Spicemas Carnival, music, arts, and traditions that make Grenada unique.</p>
        </div>
        <a href="contact.php" class="contact-btn">Contact Us</a>

    </section>

    <!-- Fun Facts -->
    <section class="fun-facts">
        <?php foreach($fun_facts as $fact): ?>
        <div class="fact">
            <span><?= $fact['icon'] ?></span>
            <h4><?= $fact['title'] ?></h4>
            <p><?= $fact['desc'] ?></p>
        </div>
        <?php endforeach; ?>
    </section>

    <!-- Collapsible History & Culture -->
    <button class="collapsible">History & Culture</button>
    <div class="content">
        <p>Grenada has a rich history influenced by Amerindian, French, and British heritage. The island is famous for its spices, vibrant festivals, and strong cultural traditions like music, dance, and local crafts. Learn about the origins of Spicemas Carnival, traditional food, and the island’s journey to independence.</p>
    </div>

    <!-- Call to Action -->
    <section class="cta">
        <a href="tours.php">Explore Tours & Plan Your Trip</a>
    </section>

</div>

<script>
// Collapsible sections
const coll = document.getElementsByClassName("collapsible");
for(let i=0;i<coll.length;i++){
    coll[i].addEventListener("click", function(){
        this.classList.toggle("active");
        const content = this.nextElementSibling;
        if(content.style.maxHeight){
            content.style.maxHeight = null;
        } else {
            content.style.maxHeight = content.scrollHeight + "px";
        }
    });
}
</script>

</body>
</html>
