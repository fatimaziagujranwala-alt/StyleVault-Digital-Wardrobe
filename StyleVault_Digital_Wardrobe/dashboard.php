
<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

$uid = $_SESSION['user_id'];

$page_title = 'Overview';
$page_heading = 'Your wardrobe, reimagined';
$active = 'dashboard';

// Clothing image path helper
$imagePath = function ($image) {
    $image = trim((string)$image);

    if ($image === '') {
        return 'assets/images/1.jpg';
    }

    // Already a complete web URL
    if (preg_match('/^https?:\/\//i', $image)) {
        return $image;
    }

    $image = str_replace('\\', '/', $image);
    $image = ltrim($image, '/');

    // If only filename is stored, add image folder
    if (strpos($image, '/') === false) {
        $image = 'assets/images/' . $image;
    }

    // Use the saved image if it exists
    if (is_file(__DIR__ . '/' . $image)) {
        return $image;
    }

    return 'assets/images/1.jpg';
};

// Total clothing items
$st = $pdo->prepare(
    "SELECT COUNT(*) FROM clothing WHERE user_id = ?"
);
$st->execute([$uid]);
$total = $st->fetchColumn();

// Total saved outfits
$st = $pdo->prepare(
    "SELECT COUNT(*) FROM outfits WHERE user_id = ?"
);
$st->execute([$uid]);
$outfitCount = $st->fetchColumn();

// Clothing categories
$st = $pdo->prepare(
    "SELECT category, COUNT(*) c
     FROM clothing
     WHERE user_id = ?
     GROUP BY category
     ORDER BY c DESC
     LIMIT 4"
);
$st->execute([$uid]);
$cats = $st->fetchAll(PDO::FETCH_ASSOC);

// Recently added clothing
$st = $pdo->prepare(
    "SELECT * FROM clothing
     WHERE user_id = ?
     ORDER BY created_at DESC
     LIMIT 4"
);
$st->execute([$uid]);
$recent = $st->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/includes/header.php';
?>

<style>
/* Empty wardrobe gallery */
.empty-wardrobe {
    background: #fff;
    border: 1px solid #eee5e8;
    border-radius: 18px;
    padding: 30px;
    text-align: center;
    overflow: hidden;
}

.empty-wardrobe h3 {
    font-family: 'Playfair Display', serif;
    font-size: 25px;
    margin: 15px 0 8px;
    color: #30232d;
}

.empty-wardrobe > p {
    color: #89818a;
    font-size: 13px;
    margin-bottom: 20px;
}

.empty-fashion-gallery {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 15px;
    margin: 10px 0 25px;
}

.empty-fashion-item {
    background: #faf6f5;
    border: 1px solid #f0e7e8;
    border-radius: 13px;
    overflow: hidden;
    padding: 10px;
}

.empty-fashion-item img {
    width: 100%;
    height: 145px;
    object-fit: contain;
    display: block;
    mix-blend-mode: multiply;
}

.empty-fashion-item span {
    display: block;
    color: #5e4854;
    font-size: 11px;
    font-weight: 700;
    margin-top: 8px;
}

.dashboard-fashion-art {
    display: flex;
    align-items: center;
    gap: 12px;
}

.dashboard-fashion-art img {
    width: 105px;
    height: 145px;
    object-fit: contain;
    background: #fff;
    border-radius: 12px;
    padding: 8px;
}

@media(max-width: 760px) {
    .empty-fashion-gallery {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .empty-fashion-item img {
        height: 125px;
    }

    .empty-wardrobe {
        padding: 18px;
    }

    .dashboard-fashion-art img {
        width: 75px;
        height: 105px;
    }
}
</style>

<div class="app-shell">

    <?php require __DIR__ . '/includes/sidebar.php'; ?>

    <main class="main-area">

        <?php require __DIR__ . '/includes/topbar.php'; ?>

        <!-- Hero Section -->
        <section class="hero-banner">

            <div>
                <span class="eyebrow light">
                    THE ART OF GETTING DRESSED
                </span>

                <h2>
                    Make room for<br>
                    <em>your kind of style.</em>
                </h2>

                <p>
                    Organise your pieces. Plan your looks.
                    Feel good every day.
                </p>

                <a class="btn cream" href="wardrobe/add.php">
                    + Add a clothing item
                </a>
            </div>

            <div class="dashboard-fashion-art">
                <img src="assets/images/5.jpg" alt="Brown handbag">
                <img src="assets/images/3.jpg" alt="Beige blazer">
            </div>

        </section>

        <!-- Dashboard Statistics -->
        <div class="stats-grid">

            <article class="stat-card">
                <div class="stat-icon pink">▣</div>
                <span class="muted">Pieces in wardrobe</span>
                <strong><?= (int)$total ?></strong>
                <small>Your collection</small>
            </article>

            <article class="stat-card">
                <div class="stat-icon lilac">✧</div>
                <span class="muted">Saved outfits</span>
                <strong><?= (int)$outfitCount ?></strong>
                <small>Looks ready to wear</small>
            </article>

            <article class="stat-card">
                <div class="stat-icon green">♡</div>
                <span class="muted">Categories</span>
                <strong><?= count($cats) ?></strong>
                <small>Ways to express yourself</small>
            </article>

        </div>

        <!-- Recently Added -->
        <div class="section-head">

            <div>
                <span class="eyebrow">YOUR COLLECTION</span>
                <h2>Recently added</h2>
            </div>

            <a class="text-link" href="wardrobe/index.php">
                View all pieces →
            </a>

        </div>

        <?php if (empty($recent)): ?>

            <!-- Empty wardrobe with real clothing pictures -->
            <div class="empty-wardrobe">

                <span class="eyebrow">A LITTLE STYLE INSPIRATION</span>

                <h3>Your closet is waiting</h3>

                <p>
                    Your favourite pieces deserve a beautiful place.
                    Start building your digital wardrobe.
                </p>

                <div class="empty-fashion-gallery">

                    <div class="empty-fashion-item">
                        <img src="assets/images/5.jpg" alt="Brown handbag">
                        <span>Handbag</span>
                    </div>

                    <div class="empty-fashion-item">
                        <img src="assets/images/10.jpg" alt="Silk scarf">
                        <span>Silk Scarf</span>
                    </div>

                    <div class="empty-fashion-item">
                        <img src="assets/images/12.jpg" alt="Black heels">
                        <span>Heels</span>
                    </div>

                    <div class="empty-fashion-item">
                        <img src="assets/images/13.jpg" alt="Pearl earrings">
                        <span>Pearl Earrings</span>
                    </div>

                    <div class="empty-fashion-item">
                        <img src="assets/images/1.jpg" alt="White shirt">
                        <span>White Shirt</span>
                    </div>

                </div>

                <a href="wardrobe/add.php" class="btn primary">
                    + Add your first item
                </a>

            </div>

        <?php else: ?>

            <div class="clothing-grid">

                <?php foreach ($recent as $item): ?>

                    <article class="clothing-card">

                        <div class="clothing-image">

                            <img
                                src="<?= htmlspecialchars($imagePath($item['image'] ?? '')) ?>"
                                alt="<?= htmlspecialchars($item['title']) ?>"
                            >

                        </div>

                        <div class="clothing-info">

                            <span class="tag">
                                <?= htmlspecialchars($item['category']) ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($item['title']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($item['color'] ?? '') ?>
                                ·
                                <?= htmlspecialchars($item['season'] ?? '') ?>
                            </p>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
