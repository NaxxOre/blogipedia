<?php
require "../config/database.php";

if (isset($_POST['submit'])) {
    session_start();

    $author_id = $_SESSION['user-id'];
    $item_name = filter_var($_POST['item_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $price = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $in_stock = filter_var($_POST['in_stock'], FILTER_SANITIZE_NUMBER_INT);
    $thumbnail = $_FILES['thumbnail'];

    // Validate form inputs
    if (empty($item_name) || empty($description) || empty($price) || empty($in_stock) || empty($thumbnail['name'])) {
        $_SESSION['add-sell-post'] = "All fields are required.";
    } else {
        // Handle image upload
        $time = time(); // Unique name for file
        $thumbnail_name = $time . "_" . basename($thumbnail['name']);
        $thumbnail_tmp_name = $thumbnail['tmp_name'];
        $thumbnail_destination_path = "../images/" . $thumbnail_name;

        $allowed_extensions = ['jpg', 'jpeg', 'png'];
        $file_extension = strtolower(pathinfo($thumbnail_name, PATHINFO_EXTENSION));

        if (in_array($file_extension, $allowed_extensions)) {
            if ($thumbnail['size'] < 2 * 1024 * 1024) { // Max 2MB
                move_uploaded_file($thumbnail_tmp_name, $thumbnail_destination_path);
            } else {
                $_SESSION['add-sell-post'] = "File size too large. Max: 2MB.";
            }
        } else {
            $_SESSION['add-sell-post'] = "Invalid file type. Allowed: JPG, JPEG, PNG.";
        }
    }

    if (isset($_SESSION['add-sell-post'])) {
        $_SESSION['add-sell-post-data'] = $_POST;
        header("Location: " . ROOT_URL . "admin/add-sell-post.php");
        exit();
    } else {
        // Insert into the `sell_posts` table with default status as "pending"
        $query = "INSERT INTO sell_posts (item_name, description, price, thumbnail, in_stock, author_id, status) 
                  VALUES (?, ?, ?, ?, ?, ?, 'pending')";
        $stmt = $connection->prepare($query);
        $stmt->bind_param("ssdssi", $item_name, $description, $price, $thumbnail_name, $in_stock, $author_id);
        $stmt->execute();
        $stmt->close();

        if ($stmt) {
            $_SESSION['add-sell-post-success'] = "Sell post submitted for approval.";
        } else {
            $_SESSION['add-sell-post'] = "Failed to submit sell post.";
        }

        // **Redirect to the correct admin page after adding a sell post**
        header("Location: " . ROOT_URL . "admin/notifications.php");
        exit();
    }
}
?>
