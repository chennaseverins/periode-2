<?php
$producten = [
    "ultrakill" => [
        "naam" => "Ultrakill Gianni",
        "prijs" => "19.99",
        "afbeelding" => "workshop 3/fotos/foto's 2/ultrakill gianni.png",
        "beschrijving" => "De beste Gianni's van de markt! Een opvallende keuze voor fans van Ultrakill.",
    ],
    "angry" => [
        "naam" => "Angry Gianni",
        "prijs" => "14.99",
        "afbeelding" => "workshop 3/fotos/foto's 2/angry gianni.png",
        "beschrijving" => "Deze boze Gianni is boos natuurlijk niet op jou!. Binnenkort niet meer beschikbaar vanwege de hoge vraag.",
    ],
    "maid-dress" => [
        "naam" => "Maid dress Gianni",
        "prijs" => "24.99",
        "afbeelding" => "workshop 3/fotos/foto's 2/maid dress gianni.png",
        "beschrijving" => "Een bijzondere Gianni in een maid dress, voor wie iets unieks zoekt.",
    ],
    "sleepy" => [
        "naam" => "Sleepy Gianni",
        "prijs" => "9.99",
        "afbeelding" => "workshop 3/fotos/foto's 2/sleepy gianni.png",
        "beschrijving" => "Deze slaperige Gianni is een rustige en schattige toevoeging aan je verzameling.",
    ],
    "cookie" => [
        "naam" => "Cookie Gianni",
        "prijs" => "12.99",
        "afbeelding" => "workshop 3/fotos/cookie gianni.png",
        "beschrijving" => "Deze Cookie Gianni is zoet, vrolijk en perfect voor een speelse toevoeging aan je collectie.",
    ],
    "jar-gianni" => [
        "naam" => "Jar Gianni",
        "prijs" => "17.49",
        "afbeelding" => "workshop 3/fotos/jar janni.png",
        "beschrijving" => "Deze Jar Gianni valt op met een unieke, potachtige uitstraling en een verrassend karakter. Samen met de mark die jant hebben we een unieke Gianni gecreëerd die de aandacht trekt en een glimlach op je gezicht tovert, of je nu fan bent van Gianni of gewoon iets bijzonders zoekt.",
    ],
];

$slug = $_GET["product"] ?? "";
$product = is_string($slug) ? ($producten[$slug] ?? null) : null;

if ($product === null) {
    http_response_code(404);
}

$title = $product === null ? "Product niet gevonden" : $product["naam"];
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, "UTF-8") ?> | GianniSpotKabloey</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div id="container">
        <header id="header">
            <h1>GianniSpotKabloey</h1>
        </header>

        <main id="content">
            <a class="terug-link" href="index.php#producten">&larr; Terug naar alle Gianni's</a>

            <?php if ($product === null): ?>
                <p id="product-fout" class="product-fout">Dit product kon niet worden gevonden.</p>
            <?php else: ?>
                <article class="product-detail">
                    <img
                        src="<?= htmlspecialchars($product["afbeelding"], ENT_QUOTES, "UTF-8") ?>"
                        alt="<?= htmlspecialchars($product["naam"], ENT_QUOTES, "UTF-8") ?>"
                    >
                    <div class="product-info">
                        <h2><?= htmlspecialchars($product["naam"], ENT_QUOTES, "UTF-8") ?></h2>
                        <p class="prijs">&euro;<?= htmlspecialchars($product["prijs"], ENT_QUOTES, "UTF-8") ?></p>
                        <p><?= htmlspecialchars($product["beschrijving"], ENT_QUOTES, "UTF-8") ?></p>
                        <form action="bestellen.php" method="post" class="bestel-snel-form">
                            <input type="hidden" name="actie" value="toevoegen">
                            <input type="hidden" name="product" value="<?= htmlspecialchars($slug, ENT_QUOTES, "UTF-8") ?>">
                            <label for="hoeveelheid">Aantal</label>
                            <input id="hoeveelheid" name="hoeveelheid" type="number" min="1" max="10" value="1" required>
                            <button class="primaire-knop" type="submit">Bestel dit product</button>
                        </form>
                    </div>
                </article>
            <?php endif; ?>
        </main>

        <footer id="footer">
            <p>&copy; <?= date("Y") ?> GianniSpotKabloey. Alle rechten voorbehouden.</p>
        </footer>
    </div>
</body>
</html>
