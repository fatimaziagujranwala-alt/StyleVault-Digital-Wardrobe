
<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$uid = $_SESSION['user_id'];
$error = '';

$page_title = 'Add clothing';
$page_heading = 'Add to your wardrobe';
$active = 'wardrobe';

// Available clothing images
$wardrobeImages = [
    '1.jpg'  => 'White Shirt',
    '2.jpg'  => 'Blue Jeans',
    '3.jpg'  => 'Pink Dress',
    '4.jpg'  => 'Beige Blazer',
    '5.jpg'  => 'White Sneakers',
    '6.jpg'  => 'Brown Handbag',
    '7.jpg'  => 'Lavender Sweater',
    '8.jpg'  => 'Black Skirt',
    '9.jpg'  => 'Cream Cardigan',
    '10.jpg' => 'Blue Kurta',
    '11.jpg' => 'Gold Watch',
    '12.jpg' => 'Silk Scarf',
    '13.jpg' => 'Black Heels',
    '14.jpg' => 'Pearl Earrings',
    '15.jpg' => 'Trench Coat'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? 'Tops';
    $color = trim($_POST['color'] ?? '');
    $season = $_POST['season'] ?? 'All Season';
    $imageFile = $_POST['image'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    if ($title === '') {
        $error = 'Please enter an item name.';
    } elseif (
        !array_key_exists($imageFile, $wardrobeImages) ||
        !file_exists(__DIR__ . '/../assets/images/' . $imageFile)
    ) {
        $error = 'Please select an available clothing image.';
    } else {

        $image = 'assets/images/' . $imageFile;

        $st = $pdo->prepare(
            "INSERT INTO clothing
            (user_id, title, category, color, season, image, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $st->execute([
            $uid,
            $title,
            $category,
            $color,
            $season,
            $image,
            $notes
        ]);

        header('Location: index.php');
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="app-shell">

    <?php require __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="main-area">

        <?php require __DIR__ . '/../includes/topbar.php'; ?>

        <div class="form-card">

            <span class="eyebrow">NEW WARDROBE PIECE</span>

            <h2>Add a clothing item</h2>

            <p class="muted">
                Save the details so you can find them whenever you need.
            </p>

            <?php if ($error): ?>
                <div class="alert error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" class="data-form">

                <label>Item name</label>
                <input
                    type="text"
                    name="title"
                    required
                    placeholder="e.g. White cotton shirt"
                >

                <div class="two-col">

                    <div>
                        <label>Category</label>

                        <select name="category">
                            <?php foreach (
                                ['Tops', 'Bottoms', 'Dresses', 'Shoes',
                                'Outerwear', 'Accessories'] as $c
                            ): ?>
                                <option value="<?= htmlspecialchars($c) ?>">
                                    <?= htmlspecialchars($c) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label>Colour</label>
                        <input
                            type="text"
                            name="color"
                            placeholder="e.g. White"
                        >
                    </div>

                </div>

                <label>Season</label>

                <select name="season">
                    <?php foreach (
                        ['All Season', 'Spring', 'Summer', 'Autumn', 'Winter'] as $s
                    ): ?>
                        <option value="<?= htmlspecialchars($s) ?>">
                            <?= htmlspecialchars($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Choose a clothing image</label>

                <div class="image-choices">

                    <?php foreach ($wardrobeImages as $file => $name): ?>

                        <?php
                        $fullPath = __DIR__ . '/../assets/images/' . $file;
                        ?>

                        <?php if (file_exists($fullPath)): ?>

                            <label class="image-choice">

                                <input
                                    type="radio"
                                    name="image"
                                    value="<?= htmlspecialchars($file) ?>"
                                    required
                                >

                                <img
                                    src="../assets/images/<?= htmlspecialchars($file) ?>"
                                    alt="<?= htmlspecialchars($name) ?>"
                                >

                                <span>
                                    <?= htmlspecialchars($name) ?>
                                </span>

                            </label>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </div>

                <label>Notes (optional)</label>

                <textarea
                    name="notes"
                    rows="3"
                    placeholder="Fabric, fit or styling notes..."
                ></textarea>

                <div class="form-actions">

                    <a class="btn outline" href="index.php">
                        Cancel
                    </a>

                    <button type="submit" class="btn primary">
                        Save item
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
