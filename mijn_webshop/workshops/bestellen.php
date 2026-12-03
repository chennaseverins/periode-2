<?php
session_start();

$producten = [
    "ultrakill" => ["naam" => "Ultrakill Gianni", "prijs" => 19.99, "afbeelding" => "workshop 3/fotos/foto's 2/ultrakill gianni.png"],
    "angry" => ["naam" => "Angry Gianni", "prijs" => 14.99, "afbeelding" => "workshop 3/fotos/foto's 2/angry gianni.png"],
    "maid-dress" => ["naam" => "Maid dress Gianni", "prijs" => 24.99, "afbeelding" => "workshop 3/fotos/foto's 2/maid dress gianni.png"],
    "sleepy" => ["naam" => "Sleepy Gianni", "prijs" => 9.99, "afbeelding" => "workshop 3/fotos/foto's 2/sleepy gianni.png"],
    "cookie" => ["naam" => "Cookie Gianni", "prijs" => 12.99, "afbeelding" => "workshop 3/fotos/cookie gianni.png"],
    "jar-gianni" => ["naam" => "Jar Gianni", "prijs" => 17.49, "afbeelding" => "workshop 3/fotos/jar janni.png"],
];

if (!isset($_SESSION["winkelwagen"])) {
    $_SESSION["winkelwagen"] = [];
}

$melding = "";
$foutmelding = "";

$totaal = 0;
foreach ($_SESSION["winkelwagen"] as $slug => $hoeveelheid) {
    if (isset($producten[$slug])) {
        $totaal += $producten[$slug]["prijs"] * $hoeveelheid;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $actie = $_POST["actie"] ?? "";

    if ($actie === "toevoegen") {
        $slug = $_POST["product"] ?? "";
        $hoeveelheid = filter_input(INPUT_POST, "hoeveelheid", FILTER_VALIDATE_INT);

        if (isset($producten[$slug]) && $hoeveelheid !== false && $hoeveelheid >= 1 && $hoeveelheid <= 10) {
            $_SESSION["winkelwagen"][$slug] = ($_SESSION["winkelwagen"][$slug] ?? 0) + $hoeveelheid;
            $melding = "Het product is toegevoegd aan je bestelling.";
        } else {
            $foutmelding = "Kies een geldig product en aantal.";
        }
    }

    if ($actie === "verwijderen") {
        $slug = $_POST["product"] ?? "";
        unset($_SESSION["winkelwagen"][$slug]);
    }

    if ($actie === "plaatsen") {
        $naam = trim($_POST["naam"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $adres = trim($_POST["adres"] ?? "");
        $postcode = trim($_POST["postcode"] ?? "");
        $plaats = trim($_POST["plaats"] ?? "");

        if (empty($_SESSION["winkelwagen"])) {
            $foutmelding = "Je winkelwagen is leeg.";
        } elseif ($naam === "" || $email === "" || $adres === "" || $postcode === "" || $plaats === "") {
            $foutmelding = "Vul alle verplichte velden in.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $foutmelding = "Vul een geldig e-mailadres in.";
        } else {
            $_SESSION["laatste_bestelling"] = [
                "naam" => $naam,
                "email" => $email,
                "aantal" => array_sum($_SESSION["winkelwagen"]),
                "totaal" => $totaal,
            ];
            $_SESSION["winkelwagen"] = [];
            header("Location: bedankt.php");
            exit;
        }
    }
}

include __DIR__ . "/includes/header.php";
?>

<main id="content">
    <h2>Bestellen</h2>

    <?php if ($melding !== ""): ?>
        <p class="melding"><?= $melding ?></p>
    <?php endif; ?>
    <?php if ($foutmelding !== ""): ?>
        <p class="foutmelding"><?= htmlspecialchars($foutmelding, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <div class="bestel-layout">
        <section class="bestel-producten" aria-labelledby="winkelwagen-titel">
            <h3 id="winkelwagen-titel">Je bestelling</h3>

            <?php if (empty($_SESSION["winkelwagen"])): ?>
                <p>Je winkelwagen is nog leeg.</p>
                <a class="terug-link" href="index.php#producten">Bekijk de producten</a>
            <?php else: ?>
                <?php foreach ($_SESSION["winkelwagen"] as $slug => $hoeveelheid): ?>
                    <?php if (!isset($producten[$slug])) continue; ?>
                    <?php $product = $producten[$slug]; ?>
                    <article class="bestel-regel">
                        <img src="<?= htmlspecialchars($product["afbeelding"], ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($product["naam"], ENT_QUOTES, "UTF-8") ?>">
                        <div>
                            <h3><?= htmlspecialchars($product["naam"], ENT_QUOTES, "UTF-8") ?></h3>
                            <span><?= $hoeveelheid ?> x &euro;<?= number_format($product["prijs"], 2, ",", ".") ?></span>
                        </div>
                        <strong>&euro;<?= number_format($product["prijs"] * $hoeveelheid, 2, ",", ".") ?></strong>
                        <form method="post">
                            <input type="hidden" name="actie" value="verwijderen">
                            <input type="hidden" name="product" value="<?= htmlspecialchars($slug, ENT_QUOTES, "UTF-8") ?>">
                            <button class="verwijder-knop" type="submit">Verwijder</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <aside class="bestel-samenvatting">
            <h3>Aflevergegevens</h3>
            <?php if (!empty($_SESSION["winkelwagen"])): ?>
                <form class="checkout-vorm" method="post">
                    <input type="hidden" name="actie" value="plaatsen">

                    <label for="naam">Naam *</label>
                    <input id="naam" name="naam" type="text" required>

                    <label for="email">E-mail *</label>
                    <input id="email" name="email" type="email" required>

                    <label for="adres">Adres *</label>
                    <input id="adres" name="adres" type="text" required>

                    <label for="postcode">Postcode *</label>
                    <input id="postcode" name="postcode" type="text" required>

                    <label for="plaats">Plaats *</label>
                    <input id="plaats" name="plaats" type="text" required>

                    <p class="totaal"><span>Totaal</span><span>&euro;<?= number_format($totaal, 2, ",", ".") ?></span></p>
                    <button class="primaire-knop" type="submit">Bestelling plaatsen</button>
                </form>
            <?php else: ?>
                <p>Voeg eerst een product toe.</p>
            <?php endif; ?>
        </aside>
    </div>
</main>

<?php include __DIR__ . "/includes/footer.php"; ?>
