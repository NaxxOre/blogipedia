<?php
require "config/database.php";

if (isset($_POST['confirm']) || isset($_POST['reject'])) {
    $order_id = filter_var($_POST['order_id'], FILTER_SANITIZE_NUMBER_INT);
    $is_confirmed = isset($_POST['confirm']) ? 1 : 0;

    // Update order status
    $query = "UPDATE orders SET is_confirmed = $is_confirmed WHERE id = $order_id";
    mysqli_query($connection, $query);

    // If confirmed, update stock quantity
    if ($is_confirmed) {
        $order_query = "SELECT sell_post_id FROM orders WHERE id = $order_id";
        $order_result = mysqli_query($connection, $order_query);
        $order = mysqli_fetch_assoc($order_result);
        $sell_post_id = $order['sell_post_id'];

        $update_query = "UPDATE sell_posts SET in_stock = in_stock - 1 WHERE id = $sell_post_id";
        mysqli_query($connection, $update_query);
    }

    $_SESSION['order_status'] = "Order status updated successfully!";
    header("location: " . ROOT_URL . 'admin/orders.php');
    die();
}
?>