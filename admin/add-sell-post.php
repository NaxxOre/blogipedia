<?php
include "partials/header.php";

// Fetch categories from the database
$query = "SELECT * FROM categories";
$categories = mysqli_query($connection, $query);

// Get back form data if form was invalid
$item_name = $_SESSION['add-sell-post-data']['item_name'] ?? null;
$price = $_SESSION['add-sell-post-data']['price'] ?? null;
$description = $_SESSION['add-sell-post-data']['description'] ?? null;
$in_stock = $_SESSION['add-sell-post-data']['in_stock'] ?? null;
unset($_SESSION['add-sell-post-data']);
?>

<section class="form__section">
    <div class="container form__section-container">
        <h2>Add Sell Post</h2>
        <?php if (isset($_SESSION['add-sell-post'])) : ?>
            <div class="alert__message error">
                <p>
                    <?= $_SESSION['add-sell-post'];
                    unset($_SESSION['add-sell-post']); ?>
                </p>
            </div>
        <?php endif ?>
        <form action="<?= ROOT_URL ?>admin/add-sell-post-logic.php" enctype="multipart/form-data" method="POST">
            <input type="text" name="item_name" value="<?= $item_name ?>" placeholder="Item Name" required>
            <input type="number" name="price" value="<?= $price ?>" placeholder="Price" required>
            <textarea rows="8" name="description" placeholder="Description" required><?= $description ?></textarea>
            <input type="number" name="in_stock" value="<?= $in_stock ?>" placeholder="In Stock" required>
            <div class="form__control">
                <label for="thumbnail">Add Thumbnail</label>
                <input type="file" name="thumbnail" id="thumbnail" required>
            </div>
            <button type="submit" name="submit" class="btn">Add Sell Post</button>
        </form>
    </div>
</section>

<?php
include '../partials/footer.php';
?>