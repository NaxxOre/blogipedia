<?php
require '../config/database.php';

if (isset($_POST['submit'])) {
    $author_id = $_SESSION['user-id'];
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $body = filter_var($_POST['body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $company_name = filter_var($_POST['company_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $form_id = filter_var($_POST['form_id'], FILTER_SANITIZE_NUMBER_INT);
    $thumbnail = $_FILES['thumbnail'];

    // Validate required fields
    if (empty($title)) {
        $_SESSION['add-post'] = "Enter post title";
    } elseif (empty($company_name)) {
        $_SESSION['add-post'] = "Enter company name";
    } elseif (empty($body)) {
        $_SESSION['add-post'] = "Enter post body";
    } elseif (empty($thumbnail['name'])) {
        $_SESSION['add-post'] = "Choose post thumbnail";
    } else {
        // Process thumbnail
        $time = time();
        $thumbnail_name = $time . "_" . $thumbnail['name'];
        $thumbnail_tmp_name = $thumbnail['tmp_name'];
        $thumbnail_destination_path = "../uploads/" . $thumbnail_name;

        $allowed_files = ['jpg', 'png', 'jpeg'];
        $extension = pathinfo($thumbnail_name, PATHINFO_EXTENSION);
        
        if (in_array($extension, $allowed_files)) {
            if ($thumbnail['size'] < 2000000) {
                if (!move_uploaded_file($thumbnail_tmp_name, $thumbnail_destination_path)) {
                    $_SESSION['add-post'] = "File upload failed";
                    header('location: ' . ROOT_URL . 'admin/add-business-post.php');
                    die();
                }
            } else {
                $_SESSION['add-post'] = "File size too big. Should be less than 2MB";
            }
        } else {
            $_SESSION['add-post'] = "File should be PNG, JPG, or JPEG";
        }
    }

    // If there's an error, redirect back to the form
    if (isset($_SESSION['add-post'])) {
        $_SESSION['add-business-data'] = $_POST;
        header('location: ' . ROOT_URL . 'admin/add-business-post.php');
        die();
    }

    // Insert into business_posts table
    $query = "INSERT INTO business_posts (title, company_name, body, thumbnail, form_id, author_id, date_time) 
              VALUES (?, ?, ?, ?, ?, ?, NOW())";

    // Prepare the statement
    if ($stmt = mysqli_prepare($connection, $query)) {
        mysqli_stmt_bind_param($stmt, "sssssi", $title, $company_name, $body, $thumbnail_name, $form_id, $author_id);
        
        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['add-post-success'] = "New business post added successfully";
            header("location: " . ROOT_URL . 'admin/index.php');
            die();
        } else {
            $_SESSION['add-post'] = "Failed to add business post: " . mysqli_error($connection);
            header("location: " . ROOT_URL . 'admin/add-business-post.php');
            die();
        }
    } else {
        $_SESSION['add-post'] = "Failed to prepare the SQL statement.";
        header("location: " . ROOT_URL . 'admin/add-business-post.php');
        die();
    }
}

header("location: " . ROOT_URL . 'admin/index.php');
die();
?>