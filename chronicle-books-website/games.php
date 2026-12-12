
<?php
require_once __DIR__ . "/data/products.php";
$pageTitle = "Games";
include __DIR__ . "/includes/header.php";
?>

<h1>Games</h1>
<div class="product-grid">

<?php foreach ($products as $product):
    if ($product["type"] !== "Game") continue;
?>

<article class="product-card">
    <img src="/assets/icons/<?= htmlspecialchars($product["icon"]) ?>"
         alt="<?= htmlspecialchars($product["name"]) ?>">
    <h2><?= htmlspecialchars($product["name"]) ?></h2>
    <a href="details.php?id=<?= urlencode($product["id"]) ?>">
        View Details
    </a>
</article>

<?php endforeach; ?>

</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
