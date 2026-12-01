<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GianniSpotKabloey</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div id="container">
        <header id="header">
            <h1 id="top">GianniSpotKabloey</h1>
            <nav class="hoofdmenu" aria-label="Hoofdnavigatie">
                <a class="menu-knop" href="index.php">Home</a>

                <details class="menu-dropdown">
                    <summary class="menu-knop">Menu</summary>
                    <div class="menu-lijst">
                        <a href="#producten">Alle Gianni's</a>
                        <a href="product.php?product=ultrakill">Ultrakill Gianni</a>
                        <a href="product.php?product=angry">Angry Gianni</a>
                        <a href="product.php?product=maid-dress">Maid dress Gianni</a>
                        <a href="product.php?product=sleepy">Sleepy Gianni</a>
                        <a href="product.php?product=cookie">Cookie Gianni</a>
                        <a href="product.php?product=jar-gianni">Jar Gianni</a>
                    </div>
                </details>

                <a class="menu-knop" href="#over-ons">About Us</a>
                <a class="menu-knop" href="#contact">Contact</a>
            </nav>
        </header>

        <main id="content">
            <p>Welkom bij GianniSpotKabloey, de webshop voor gianni's.</p>

            <section id="producten">
                <h2>Onze Gianni's</h2>

                <div class="gianni-gallery">
                    <?php
                    $giannis = [
                        ["slug" => "ultrakill", "naam" => "Ultrakill Gianni", "prijs" => "19.99", "afbeelding" => "workshop 3/fotos/foto's 2/ultrakill gianni.png", "beschrijving" => "De beste gianni's van de markt!"],
                        ["slug" => "angry", "naam" => "Angry Gianni", "prijs" => "14.99", "afbeelding" => "workshop 3/fotos/foto's 2/angry gianni.png", "beschrijving" => "Binnenkort niet meer beschikbaar."],
                        ["slug" => "maid-dress", "naam" => "Maid dress Gianni", "prijs" => "24.99", "afbeelding" => "workshop 3/fotos/foto's 2/maid dress gianni.png", "beschrijving" => "Een bijzondere Gianni in een maid dress."],
                        ["slug" => "sleepy", "naam" => "Sleepy Gianni", "prijs" => "9.99", "afbeelding" => "workshop 3/fotos/foto's 2/sleepy gianni.png", "beschrijving" => "De perfecte Gianni om rustig bij weg te dromen."],
                        ["slug" => "cookie", "naam" => "Cookie Gianni", "prijs" => "12.99", "afbeelding" => "workshop 3/fotos/cookie gianni.png", "beschrijving" => "Een zoete Gianni met een echte cookie-vibe."],
                        ["slug" => "jar-gianni", "naam" => "Jar Gianni", "prijs" => "17.49", "afbeelding" => "workshop 3/fotos/jar janni.png", "beschrijving" => "Een unieke Gianni in een opvallende jar-achtige look."]
                    ];

                    foreach ($giannis as $gianni) {
                        echo '<a class="gianni-link" href="product.php?product=' . htmlspecialchars($gianni["slug"]) . '">';
                        echo '<article class="gianni-item">';
                        echo '<img src="' . htmlspecialchars($gianni["afbeelding"]) . '" alt="' . htmlspecialchars($gianni["naam"]) . '">';
                        echo '<h3>' . htmlspecialchars($gianni["naam"]) . '</h3>';
                        echo '<p class="prijs">&euro;' . htmlspecialchars($gianni["prijs"]) . '</p>';
                        echo '<p>' . htmlspecialchars($gianni["beschrijving"]) . '</p>';
                        echo '<span class="bekijk-product">Bekijk product</span>';
                        echo '</article>';
                        echo '</a>';
                    }
                    ?>
                </div>

                <p>Bij ons vind je gianni's voor elke stijl.</p>
                <ul id="gianni-lijst">
                    <li>Angry Gianni</li>
                    <li>Maid dress Gianni</li>
                    <li>Ultrakill Gianni</li>
                    <li>Sleepy Gianni</li>
                    <li>Cookie Gianni</li>
                    <li>Jar Gianni</li>
                </ul>

                <h3>Hoe te bestellen?</h3>
                <ol>
                    <li>Stap 1: Kies je favoriete gianni.</li>
                    <li>Stap 2: Voeg het toe aan je winkelmandje.</li>
                    <li>Stap 3: Rond de betaling af.</li>
                    <li>Stap 4: Wacht op de levering van je gianni.</li>
                </ol>
            </section>

            <section id="over-ons">
                <h2>Over ons</h2>
                <p>GianniSpotKabloey is opgericht door 1 student van het GLU.</p>
            </section>

            <section id="contact">
                <h2>Contact</h2>
                <p>Contactgegevens worden nog toegevoegd.</p>
            </section>
        </main>

        <footer id="footer">
            <div id="footer">&copy; <?php echo date("Y"); ?> GianniSpotKabloey</div>
            <p>&copy; 2026 GianniSpotKabloey. Alle rechten voorbehouden.</p>
        </footer>
    </div>
</body>
</html>
