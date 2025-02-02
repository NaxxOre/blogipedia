<?php
include "partials/header.php";

// Fetch current user-id from session
$current_user_id = $_SESSION['user-id'];

// Check if the "type" column exists in "posts"
$type_column_exists = false;
$type_check_query = "SHOW COLUMNS FROM posts LIKE 'type'";
$type_check_result = mysqli_query($connection, $type_check_query);

if (mysqli_num_rows($type_check_result) > 0) {
    $type_column_exists = true;
}

// Fetch regular posts (only if "type" column exists)
if ($type_column_exists) {
    $query = "SELECT id, title, category_id FROM posts WHERE author_id = $current_user_id AND type = 'blog' ORDER BY id DESC";
} else {
    $query = "SELECT id, title, category_id FROM posts WHERE author_id = $current_user_id ORDER BY id DESC";
}

$posts = mysqli_query($connection, $query);

// Check for query errors
if (!$posts) {
    die("Error fetching posts: " . mysqli_error($connection));
}

// Handle Sell Post Approval/Rejection (handled directly in index.php)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_is_admin'])) {
    if (isset($_POST['approve']) || isset($_POST['reject'])) {
        $post_id = intval($_POST['post_id']);
        $new_status = isset($_POST['approve']) ? 'approved' : 'rejected';

        // Update the sell post status
        $update_query = "UPDATE sell_posts SET status = ? WHERE id = ?";
        $stmt = mysqli_prepare($connection, $update_query);
        mysqli_stmt_bind_param($stmt, "si", $new_status, $post_id);
        $update_result = mysqli_stmt_execute($stmt);

        if (!$update_result) {
            die("Error updating sell post: " . mysqli_error($connection));
        }

        mysqli_stmt_close($stmt);
        header("Location: index.php");
        exit();
    }
}

// Fetch pending sell post requests (for admin)
$requests_query = "SELECT id, item_name FROM sell_posts WHERE status = 'pending'";
$requests_result = mysqli_query($connection, $requests_query);

// Check for query errors
if (!$requests_result) {
    die("Error fetching sell post requests: " . mysqli_error($connection));
}
?>

<section class="dashboard">
    <div class="container dashboard__container">
        <button id="show__sidebar-btn" class="sidebar__toggle"><i class="uil uil-angle-right-b"></i></button>
        <button id="hide__sidebar-btn" class="sidebar__toggle"><i class="uil uil-angle-left-b"></i></button>

        <aside>
            <ul>
                <li>
                    <a href="<?= ROOT_URL ?>admin/add-post.php">
                        <i class="uil uil-pen"></i>
                        <h5>Add Post</h5>
                    </a>
                </li>
                <li>
                    <a href="<?= ROOT_URL ?>admin/add-business-post.php">
                        <i class="uil uil-briefcase"></i>
                        <h5>Add Business Post</h5>
                    </a>
                </li>
                <li>
                    <a href="<?= ROOT_URL ?>admin/add-sell-post.php">
                        <i class="uil uil-shopping-cart"></i>
                        <h5>Add Sell Post</h5>
                    </a>
                </li>
                <li>
                    <a href="<?= ROOT_URL ?>admin/notifications.php">
                        <i class="uil uil-clock"></i>
                        <h5>Notifications</h5>
                    </a>
                </li>
                <li>
                    <a href="<?= ROOT_URL ?>admin/index.php" class="active">
                        <i class="uil uil-postcard"></i>
                        <h5>Manage Posts</h5>
                    </a>
                </li>

                <?php if (isset($_SESSION['user_is_admin'])) : ?>
                    <li>
                        <a href="<?= ROOT_URL ?>admin/add-user.php">
                            <i class="uil uil-user-plus"></i>
                            <h5>Add User</h5>
                        </a>
                    </li>
                    <li>
                        <a href="<?= ROOT_URL ?>admin/manage-users.php">
                            <i class="uil uil-users-alt"></i>
                            <h5>Manage Users</h5>
                        </a>
                    </li>
                    <li>
                        <a href="<?= ROOT_URL ?>admin/add-category.php">
                            <i class="uil uil-edit"></i>
                            <h5>Add Category</h5>
                        </a>
                    </li>
                    <li>
                        <a href="<?= ROOT_URL ?>admin/manage-categories.php">
                            <i class="uil uil-list-ul"></i>
                            <h5>Manage Categories</h5>
                        </a>
                    </li>
                <?php endif ?>
            </ul>
        </aside>

        <main>
            <h2>Manage Posts</h2>
            <table>
                <?php if (mysqli_num_rows($posts) > 0): ?>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($post = mysqli_fetch_assoc($posts)): ?>
                            <?php
                            $category_id = $post['category_id'];
                            $category_query = "SELECT title FROM categories WHERE id = $category_id";
                            $category_result = mysqli_query($connection, $category_query);
                            $category = mysqli_fetch_assoc($category_result);
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($post['title']) ?></td>
                                <td><?= htmlspecialchars($category['title']) ?></td>
                                <td><a href="<?= ROOT_URL ?>admin/edit-post.php?id=<?= $post['id'] ?>" class="btn sm">Edit</a></td>
                                <td><a href="<?= ROOT_URL ?>admin/delete-post.php?id=<?= $post['id'] ?>" class="btn sm danger">Delete</a></td>
                            </tr>
                        <?php endwhile ?>
                    </tbody>
                <?php else: ?>
                    <div class="alert alert__message error"><?= "No posts found" ?></div>
                <?php endif ?>
            </table>

            <?php if (isset($_SESSION['user_is_admin'])) : ?>
                <h2>Manage Sell Post Requests</h2>
                <table>
                    <?php if (mysqli_num_rows($requests_result) > 0): ?>
                        <thead>
                            <tr>
                                <th>Item Name</th>
                                <th>View</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($request = mysqli_fetch_assoc($requests_result)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($request['item_name']) ?></td>
                                    <td>
                                        <a href="<?= ROOT_URL ?>admin/sell-description.php?id=<?= $request['id'] ?>" class="btn sm">View</a>
                                    </td>
                                    <td>
                                        <form method="POST">
                                            <input type="hidden" name="post_id" value="<?= $request['id'] ?>">
                                            <button type="submit" name="approve" class="btn sm">Approve</button>
                                            <button type="submit" name="reject" class="btn sm danger">Reject</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile ?>
                        </tbody>
                    <?php else: ?>
                        <div class="alert alert__message error"><?= "No pending requests" ?></div>
                    <?php endif ?>
                </table>
            <?php endif; ?>
        </main>
    </div>
</section>

<?php
include "../partials/footer.php";
?>
