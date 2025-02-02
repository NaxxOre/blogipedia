<?php 
include 'partials/header.php';

// Check if an ID is provided in the URL
if (isset($_GET['id'])) {
    // Sanitize the ID to prevent SQL injection
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    
    // Fetch sell post details
    $query = "SELECT * FROM sell_posts WHERE id = $id";
    $result = mysqli_query($connection, $query);
    
    // Check if the sell post exists
    if (mysqli_num_rows($result) > 0) {
        $sell_post = mysqli_fetch_assoc($result);
        
        // Fetch author details
        $author_id = $sell_post['author_id'];
        $author_query = "SELECT * FROM users WHERE id = $author_id";
        $author_result = mysqli_query($connection, $author_query);
        $author = mysqli_fetch_assoc($author_result);
    } else {
        // Redirect if sell post not found
        header('location: ' . ROOT_URL . 'blog.php');
        die();
    }
} else {
    // Redirect if no ID is provided
    header('location: ' . ROOT_URL . 'blog.php');
    die();
}
?>

<section class="singlepost sell-post">
    <div class="container singlepost__container">
        <h2><?= htmlspecialchars($sell_post['item_name']) ?></h2>
        
        <div class="post__author">
            <div class="post__author-avatar">
                <img src="./images/<?= htmlspecialchars($author['avatar']) ?>" alt="Author Avatar">
            </div>
            <div class="post__author-info">
                <h5>Seller: <?= htmlspecialchars("{$author['firstname']} {$author['lastname']}") ?></h5>
                <small>
                    <?= date("M d, Y - H:i", strtotime($sell_post['created_at'])) ?>
                </small>
            </div>
        </div>
        
        <div class="singlepost__thumbnail">
            <img src="./images/<?= htmlspecialchars($sell_post['thumbnail']) ?>" alt="<?= htmlspecialchars($sell_post['item_name']) ?>">
        </div>
        
        <div class="sell-post__details">
            <p class="price"><strong>Price:</strong> $<?= number_format($sell_post['price'], 2) ?></p>
            <p class="description"><?= htmlspecialchars($sell_post['description']) ?></p>
            <p class="stock"><strong>In Stock:</strong> <?= $sell_post['in_stock'] ?></p>
        </div>

        <?php if ($sell_post['in_stock'] > 0) : ?>
            <form action="<?= ROOT_URL ?>admin/order-logic.php" method="POST" class="buy-form">
                <input type="hidden" name="sell_post_id" value="<?= $sell_post['id'] ?>">
                
                <div class="form-group">
                    <label for="buyer_name">Your Name</label>
                    <input type="text" id="buyer_name" name="buyer_name" placeholder="Enter your name" required>
                </div>
                
                <div class="form-group">
                    <label for="buyer_email">Your Email</label>
                    <input type="email" id="buyer_email" name="buyer_email" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group quantity-control">
                    <label for="quantity">Quantity</label>
                    <input type="number" 
                           id="quantity" 
                           name="quantity" 
                           min="1" 
                           max="<?= $sell_post['in_stock'] ?>" 
                           value="1" 
                           required
                    >
                </div>
                
                <button type="submit" name="buy_now" class="btn btn-primary">Buy Now</button>
            </form>
        <?php else : ?>
            <p class="out-of-stock alert alert-danger">
                Sorry, this item is currently out of stock.
            </p>
        <?php endif; ?>
    </div>
</section>

<?php
include './partials/footer.php';
?>