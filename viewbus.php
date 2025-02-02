<?php
include "partials/header.php";

// Fetch the post from the database using the post ID from the URL
$post_id = $_GET['post_id'];
$query = "SELECT * FROM posts WHERE id = $post_id";
$post_result = mysqli_query($connection, $query);
$post = mysqli_fetch_assoc($post_result);

// Get the associated job form for this post
$form_query = "SELECT * FROM job_forms WHERE post_id = $post_id";
$form_result = mysqli_query($connection, $form_query);
$form = mysqli_fetch_assoc($form_result);
?>

<section class="view-post">
    <h2><?= $post['title'] ?></h2>
    <p><?= $post['company_name'] ?></p>
    <p><?= $post['text'] ?></p>
    <img src="uploads/<?= $post['image'] ?>" alt="Post Image">
    
    <?php if ($form): ?>
        <a href="apply-job.php?form_id=<?= $form['id'] ?>" class="apply-btn">Apply for Job</a>
    <?php endif; ?>
</section>

<?php
include "partials/footer.php";
?>
