<?php
require "config/database.php";

if (isset($_POST['buy_now'])) {
    $sell_post_id = filter_var($_POST['sell_post_id'], FILTER_SANITIZE_NUMBER_INT);
    $buyer_name = filter_var($_POST['buyer_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $buyer_email = filter_var($_POST['buyer_email'], FILTER_SANITIZE_EMAIL);

    // Insert order into database
    $query = "INSERT INTO orders (sell_post_id, buyer_name, buyer_email) VALUES ($sell_post_id, '$buyer_name', '$buyer_email')";
    $result = mysqli_query($connection, $query);

    if ($result) {
        // Update stock quantity
        $update_query = "UPDATE sell_posts SET in_stock = in_stock - 1 WHERE id = $sell_post_id";
        mysqli_query($connection, $update_query);

        // Send confirmation email (optional)
        // mail($buyer_email, "Order Confirmation", "Your order has been placed successfully.");

        $_SESSION['order_success'] = "Order placed successfully!";
    } else {
        $_SESSION['order_error'] = "Failed to place order.";
    }

    header("location: " . ROOT_URL . 'sell-post.php?id=' . $sell_post_id);
    die();
}
?>