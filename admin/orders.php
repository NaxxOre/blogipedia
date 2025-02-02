<?php
include "partials/header.php";

// Fetch all orders
$query = "SELECT * FROM orders";
$orders = mysqli_query($connection, $query);
?>

<section class="orders">
    <div class="container orders__container">
        <h2>Orders</h2>
        <?php while ($order = mysqli_fetch_assoc($orders)) : ?>
            <div class="order">
                <p>Order ID: <?= $order['id'] ?></p>
                <p>Item ID: <?= $order['sell_post_id'] ?></p>
                <p>Buyer Name: <?= $order['buyer_name'] ?></p>
                <p>Buyer Email: <?= $order['buyer_email'] ?></p>
                <form action="<?= ROOT_URL ?>admin/order-confirmation.php" method="POST">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <button type="submit" name="confirm" class="btn">Confirm</button>
                    <button type="submit" name="reject" class="btn">Reject</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php
include '../partials/footer.php';
?>