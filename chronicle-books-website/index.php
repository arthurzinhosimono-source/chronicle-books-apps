
<?php
require_once __DIR__ . "/data/products.php";
$pageTitle = "Home | Chronicle Books Collection";
include __DIR__ . "/includes/header.php";
?>

<section class="hero">
    <p class="eyebrow">DISCOVER & EXPLORE</p>
    <h1>Stories, Games & Imagination</h1>
    <p>Discover a collection of illustrated books
       and entertaining games.</p>
    <a class="hero-button" href="books.php">
        Explore the Collection
    </a>
</section>

<section>
    <h2>Featured Games & Books</h2>

    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <article class="product-card">
                <img
                    src="/assets/icons/<?= htmlspecialchars($product['icon']) ?>"
                    alt="<?= htmlspecialchars($product['name']) ?>"
                    loading="lazy">

                <p class="category">
                    <?= htmlspecialchars($product['type']) ?>
                </p>

                <h3>
                    <?= htmlspecialchars($product['name']) ?>
                </h3>

                <a href="details.php?id=<?= urlencode($product['id']) ?>">
                    View Details →
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . "/includes/footer.php"; ?>
