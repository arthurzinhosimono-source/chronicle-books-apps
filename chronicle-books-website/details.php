
<?php
require_once __DIR__ . "/data/products.php";

$id = $_GET["id"] ?? "";

$selected = null;

foreach ($products as $product) {
    if ($product["id"] === $id) {
        $selected = $product;
        break;
    }
}

if (!$selected) {
    http_response_code(404);
    exit("Product not found.");
}

$pageTitle = $selected["name"];
include __DIR__ . "/includes/header.php";

$playUrl = "https://play.google.com/store/apps/details?id="
         . urlencode($selected["id"]);
?>

<section class="details">
    <img
        class="detail-icon"
        src="/assets/icons/<?= htmlspecialchars($selected["icon"]) ?>"
        alt="<?= htmlspecialchars($selected["name"]) ?>">

    <div>
        <p><?= htmlspecialchars($selected["type"]) ?></p>
        <h1><?= htmlspecialchars($selected["name"]) ?></h1>

        <p>
            App ID:
            <?= htmlspecialchars($selected["id"]) ?>
        </p>

        <p>
            Screenshots:
            <?= (int)$selected["screenshots"] ?>
        </p>

        <h2>About this title</h2>
        <p>Description coming soon.</p>

        <a class="hero-button"
           href="<?= htmlspecialchars($playUrl) ?>"
           target="_blank"
           rel="noopener noreferrer">
            Google Play
        </a>
    </div>
</section>

<section>
    <h2>Screenshots</h2>
    <div class="screenshot-grid">
        <?php for ($i = 1;
                   $i <= $selected["screenshots"];
                   $i++): ?>

            <img
                src="/assets/screenshots/<?= htmlspecialchars($selected["id"]) ?>/<?= $i ?>.png"
                alt="Screenshot <?= $i ?>">

        <?php endfor; ?>
    </div>
</section>

<?php include __DIR__ . "/includes/footer.php"; ?>
