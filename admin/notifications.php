<?php
include "partials/header.php";

// Get current user ID
$current_user_id = $_SESSION['user-id'];

// Fetch user's own sell posts (including pending, approved, and rejected)
$query = "SELECT * FROM sell_posts WHERE author_id = $current_user_id ORDER BY created_at DESC";
$result = mysqli_query($connection, $query);

// Check for query errors
if (!$result) {
    die("Error fetching notifications: " . mysqli_error($connection));
}
?>

<section class="dashboard">
    <div class="container dashboard__container">
        <button id="show__sidebar-btn" class="sidebar__toggle"><i class="uil uil-angle-right-b"></i></button>
        <button id="hide__sidebar-btn" class="sidebar__toggle"><i class="uil uil-angle-left-b"></i></button>

        <aside>
            <ul>
                <li>
                    <a href="<?= ROOT_URL ?>admin/index.php">
                        <i class="uil uil-postcard"></i>
                        <h5>Manage Posts</h5>
                    </a>
                </li>
                <li>
                    <a href="<?= ROOT_URL ?>admin/notifications.php" class="active">
                        <i class="uil uil-bell"></i>
                        <h5>Notifications</h5>
                    </a>
                </li>
            </ul>
        </aside>

        <main>
            <h2>Sell Post Status</h2>
            <table>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Submitted At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($post = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= htmlspecialchars($post['item_name']) ?></td>
                                <td>$<?= number_format($post['price'], 2) ?></td>
                                <td>
                                    <?php if ($post['status'] == 'pending'): ?>
                                        <span class="status pending">Pending</span>
                                    <?php elseif ($post['status'] == 'approved'): ?>
                                        <span class="status approved">Approved</span>
                                    <?php else: ?>
                                        <span class="status rejected">Rejected</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date("M d, Y - H:i", strtotime($post['created_at'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                <?php else: ?>
                    <div class="alert alert__message error"><?= "No sell post requests found." ?></div>
                <?php endif; ?>
            </table>
        </main>
    </div>
</section>

<?php
include "../partials/footer.php";
?>
