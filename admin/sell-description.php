<?php
include "partials/header.php";

// Check if sell post ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request. No sell post ID provided.");
}

$sell_post_id = intval($_GET['id']);

// Fetch sell post details
$query = "SELECT sp.*, u.firstname, u.lastname, u.email 
          FROM sell_posts sp
          JOIN users u ON sp.author_id = u.id
          WHERE sp.id = ?";
$stmt = mysqli_prepare($connection, $query);
mysqli_stmt_bind_param($stmt, "i", $sell_post_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$sell_post = mysqli_fetch_assoc($result);

if (!$sell_post) {
    die("Sell post not found.");
}

mysqli_stmt_close($stmt);
?>

<section class="dashboard">
    <div class="container dashboard__container">
        <h2>Sell Post Details</h2>

        <table class="details-table">
            <tr>
                <th>Item Name:</th>
                <td><?= htmlspecialchars($sell_post['item_name']) ?></td>
            </tr>
            <tr>
                <th>Seller:</th>
                <td><?= htmlspecialchars($sell_post['firstname'] . " " . $sell_post['lastname']) ?></td>
            </tr>
            <tr>
                <th>Email:</th>
                <td><?= htmlspecialchars($sell_post['email']) ?></td>
            </tr>
            <tr>
                <th>Price:</th>
                <td>$<?= number_format($sell_post['price'], 2) ?></td>
            </tr>
            <tr>
                <th>Quantity:</th>
                <td><?= intval($sell_post['in_stock']) ?></td>
            </tr>
            <tr>
                <th>Description:</th>
                <td><?= nl2br(htmlspecialchars($sell_post['description'])) ?></td>
            </tr>
            <tr>
                <th>Submitted At:</th>
                <td><?= date("M d, Y - H:i", strtotime($sell_post['created_at'])) ?></td>
            </tr>
            <tr>
                <th>Thumbnail:</th>
                <td>
                    <img src="<?= ROOT_URL . 'images/' . $sell_post['thumbnail'] ?>" alt="<?= htmlspecialchars($sell_post['item_name']) ?>" width="150">
                </td>
            </tr>
        </table>

        <div class="actions">
            <form method="POST" action="index.php">
                <input type="hidden" name="post_id" value="<?= $sell_post['id'] ?>">
                <button type="submit" name="approve" class="btn sm">Approve</button>
                <button type="submit" name="reject" class="btn sm danger">Reject</button>
            </form>
        </div>
    </div>
</section>

<?php
include "../partials/footer.php";
?>
