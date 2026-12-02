<?php
$winkelnaam = "GianniSpotKabloey";
$giannis = [
    ["slug" => "ultrakill", "naam" => "Ultrakill Gianni", "prijs" => "19.99", "afbeelding" => "workshop 3/fotos/foto's 2/ultrakill gianni.png", "beschrijving" => "De beste gianni's van de markt!"],
    ["slug" => "angry", "naam" => "Angry Gianni", "prijs" => "14.99", "afbeelding" => "workshop 3/fotos/foto's 2/angry gianni.png", "beschrijving" => "Binnenkort niet meer beschikbaar."],
    ["slug" => "maid-dress", "naam" => "Maid dress Gianni", "prijs" => "24.99", "afbeelding" => "workshop 3/fotos/foto's 2/maid dress gianni.png", "beschrijving" => "Een bijzondere Gianni in een maid dress."],
    ["slug" => "sleepy", "naam" => "Sleepy Gianni", "prijs" => "9.99", "afbeelding" => "workshop 3/fotos/foto's 2/sleepy gianni.png", "beschrijving" => "De perfecte Gianni om rustig bij weg te dromen."],
    ["slug" => "cookie", "naam" => "Cookie Gianni", "prijs" => "12.99", "afbeelding" => "workshop 3/fotos/cookie gianni.png", "beschrijving" => "Een zoete Gianni met een echte cookie-vibe."],
    ["slug" => "jar-gianni", "naam" => "Jar Gianni", "prijs" => "17.49", "afbeelding" => "workshop 3/fotos/jar janni.png", "beschrijving" => "Een unieke Gianni in een opvallende jar-achtige look."]
];
$aantalGiannis = count($giannis);

include __DIR__ . "/includes/header.php";
?>

<main id="content">
    <section class="intro">
        <h2>Welkom bij <?php echo htmlspecialchars($winkelnaam, ENT_QUOTES, "UTF-8"); ?></h2>
        <p>Ontdek onze Gianni's en kies jouw favoriet.</p>
        <p>Bekijk het overzicht van alle <?php echo $aantalGiannis; ?> producten.</p>
    </section>

    <section id="producten" aria-labelledby="producten-titel">
        <h2 id="producten-titel">Productoverzicht</h2>

        <div class="gianni-gallery">
            <?php foreach ($giannis as $gianni): ?>
                <a class="gianni-link" href="product.php?product=<?php echo rawurlencode($gianni["slug"]); ?>">
                    <article class="gianni-item">
                        <img src="<?php echo htmlspecialchars($gianni["afbeelding"], ENT_QUOTES, "UTF-8"); ?>" alt="<?php echo htmlspecialchars($gianni["naam"], ENT_QUOTES, "UTF-8"); ?>">
                        <h3><?php echo htmlspecialchars($gianni["naam"], ENT_QUOTES, "UTF-8"); ?></h3>
                        <p class="prijs">&euro;<?php echo htmlspecialchars($gianni["prijs"], ENT_QUOTES, "UTF-8"); ?></p>
                        <p><?php echo htmlspecialchars($gianni["beschrijving"], ENT_QUOTES, "UTF-8"); ?></p>
                        <span class="bekijk-product">Bekijk details</span>
                    </article>
                </a>
            <?php endforeach; ?>
        </div>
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

<?php include __DIR__ . "/includes/footer.php"; ?>
