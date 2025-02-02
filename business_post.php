<?php
include "partials/header.php";
require "config/database.php";

if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM business_post WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $post = mysqli_fetch_assoc($result);
}
?>

<section>
    <h2><?= $post['title'] ?></h2>
    <p>Company: <?= $post['company_name'] ?></p>
    <img src="./images/<?= $post['thumbnail'] ?>" alt="">
    <p><?= $post['body'] ?></p>
    <a href="apply.php?form_id=<?= $post['form_id'] ?>" class="btn">Apply Job</a>
</section>

<?php include 'partials/footer.php'; ?>
