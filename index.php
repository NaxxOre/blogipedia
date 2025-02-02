<?php 
include 'partials/header.php';

// Fetch featured posts
$featured_query = "SELECT * FROM posts WHERE is_featured=1";
$featured_result = mysqli_query($connection, $featured_query);
$featured = mysqli_fetch_assoc($featured_result);

// Fetch selling posts
$sell_query = "SELECT * FROM sell_posts ORDER BY created_at DESC"; // Assuming you have a created_at column
$sell_posts = mysqli_query($connection, $sell_query);

// Fetch regular posts
$query = "SELECT * FROM posts WHERE is_featured=0 ORDER BY date_time DESC LIMIT 9";
$posts = mysqli_query($connection, $query);
?>

<?php if (mysqli_num_rows($featured_result) == 1) : ?>
    <section class="featured">
        <div class="container featured__container">            
            <div class="post__thumbnail">
                <img src="./images/<?= $featured['thumbnail'] ?>" alt="<?= htmlspecialchars($featured['title']) ?>">
            </div>
            <div class="post__info">
                <?php
                // Fetch category
                $category_id = $featured['category_id'];
                $category_query = "SELECT * FROM categories WHERE id=$category_id";
                $category_result = mysqli_query($connection, $category_query);
                $category = mysqli_fetch_assoc($category_result); 

                // Fetch author
                $author_id = $featured['author_id'];
                $author_query = "SELECT * FROM users WHERE id=$author_id";
                $author_result = mysqli_query($connection, $author_query);
                $author = mysqli_fetch_assoc($author_result);
                ?>
                <a href="category-posts.php?id=<?= $category_id ?>" class="category__button"><?= $category['title'] ?></a>
                <h2 class="post__title"><a href="post.php?id=<?= $featured['id'] ?>"><?= $featured['title'] ?></a></h2>
                <p class="post__body"><?= substr(html_entity_decode($featured['body']), 0, 300) ?>...</p>
                <div class="post__author-avatar">
                    <img src="./images/<?= $author['avatar'] ?>" alt="" />
                </div>
                <div class="post__author-info">
                    <h5>By: <?= "{$author['firstname']} {$author['lastname']}" ?></h5>
                    <small><?= date("M d, Y - H:i", strtotime($featured['date_time'])) ?></small>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- #region POSTS -->
<section class="posts <?= $featured ? '' : 'section__extra-margin' ?>">
    <div class="container posts__container">
        <!-- Display regular posts -->
        <?php while ($post = mysqli_fetch_assoc($posts)) : ?>
            <article class="post">
                <div class="post__thumbnail" style="width: 300px; height: 200px;">
                    <img src="./images/<?= $post['thumbnail'] ?>" alt="<?= htmlspecialchars($post['title']) ?>">
                </div>
                <div class="post__info">
                    <?php 
                    // Fetch category
                    $category_id = $post['category_id'];
                    $category_query = "SELECT * FROM categories WHERE id=$category_id";
                    $category_result = mysqli_query($connection, $category_query);
                    $category = mysqli_fetch_assoc($category_result);
                    ?>
                    <a href="<?= ROOT_URL ?>category-posts.php?id=<?= $post['category_id'] ?>" class="category__button"><?= $category['title'] ?></a>
                    <h2 class="post__title"><a href="<?= ROOT_URL ?>post.php?id=<?= $post['id'] ?>"><?= $post['title'] ?></a></h2>
                    <p class="post__body"><?= substr(html_entity_decode($post['body']), 0, 150) ?>...</p>
                    <div class="post__author">
                        <?php
                        // Fetch author
                        $author_id = $post['author_id'];
                        $author_query = "SELECT * FROM users WHERE id=$author_id";
                        $author_result = mysqli_query($connection, $author_query);
                        $author = mysqli_fetch_assoc($author_result);
                        ?>
                        <div class="post__author-avatar">
                            <img src="./images/<?= $author['avatar'] ?>" alt="" />
                        </div>
                        <div class="post__author-info">
                            <h5>By: <?= "{$author['firstname']} {$author['lastname']}" ?></h5>
                            <small><?= date("M d, Y - H:i", strtotime($post['date_time'])) ?></small>
                        </div>
                    </div>
                </div>
            </article>
        <?php endwhile; ?>

        <!-- Display selling posts -->
        <?php while ($sell_post = mysqli_fetch_assoc($sell_posts)) : ?>
            <article class="sell-post">
                <div class="post__thumbnail" style="width: 300px; height: 200px;">
                    <img src="./images/<?= $sell_post['thumbnail'] ?>" alt="<?= htmlspecialchars($sell_post['item_name']) ?>">
                </div>
                <div class="post__info">
                    <h2 class="post__title"><a href="<?= ROOT_URL ?>sellpost.php?id=<?= $sell_post['id'] ?>"><?= $sell_post['item_name'] ?></a></h2>
                    <p class="price">Price: $<?= number_format($sell_post['price'], 2) ?></p>
                    <p class="post__body"><?= substr(html_entity_decode($sell_post['description']), 0, 150) ?>...</p>
                    <div class="post__author">
                        <?php
                        // Fetch author
                        $author_id = $sell_post['author_id'];
                        $author_query = "SELECT * FROM users WHERE id=$author_id";
                        $author_result = mysqli_query($connection, $author_query);
                        $author = mysqli_fetch_assoc($author_result);
                        ?>
                        <div class="post__author-avatar">
                            <img src="./images/<?= $author['avatar'] ?>" alt="" />
                        </div>
                        <div class="post__author-info">
                            <h5>By: <?= "{$author['firstname']} {$author['lastname']}" ?></h5>
                            <small><?= date("M d, Y - H:i", strtotime($sell_post['created_at'])) ?></small>
                        </div>
                    </div>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>
<!-- #endregion POSTS -->

<section class="category__buttons">
    <div class="container category__buttons-container">
        <?php 
        $all_categories_query = "SELECT * FROM categories";
        $all_categories_result = mysqli_query($connection, $all_categories_query);
        ?>
        <?php while ($category = mysqli_fetch_assoc($all_categories_result)) : ?>
            <a href="<?= ROOT_URL ?>category-posts.php?id=<?= $category['id'] ?>" class="category__button"><?= $category['title'] ?></a>
        <?php endwhile; ?>
    </div>
</section>

<?php
include './partials/footer.php';
?>