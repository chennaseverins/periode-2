<?php
session_start();

$bestelling = $_SESSION["laatste_bestelling"] ?? null;

include __DIR__ . "/includes/header.php";
?>

<main id="content">
    <section class="bedankt-pagina" aria-labelledby="bedankt-titel">
        <div class="bedankt-mark" aria-hidden="true">&#10003;</div>
        <h2 id="bedankt-titel">Bedankt voor je bestelling!</h2>

        <?php if ($bestelling !== null): ?>
            <p>
                Bedankt, <strong><?= htmlspecialchars($bestelling["naam"], ENT_QUOTES, "UTF-8") ?></strong>.
                Je bestelling van <?= (int) $bestelling["aantal"] ?> product<?= (int) $bestelling["aantal"] === 1 ? "" : "en" ?>
                is ontvangen.
            </p>
            <p class="bedankt-totaal">
                Besteltotaal: &euro;<?= number_format((float) $bestelling["totaal"], 2, ",", ".") ?>
            </p>
            <p>De bevestiging wordt verzonden naar <strong><?= htmlspecialchars($bestelling["email"], ENT_QUOTES, "UTF-8") ?></strong>.</p>
        <?php else: ?>
            <p>Je bestelling is ontvangen. Je ontvangt binnenkort meer informatie.</p>
        <?php endif; ?>

        <a class="primaire-knop bedankt-knop" href="index.php#producten">Verder winkelen</a>
    </section>
</main>

<?php
unset($_SESSION["laatste_bestelling"]);
include __DIR__ . "/includes/footer.php";
?>
