<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require '../config/database.php';

// Fetch Pending Sell Post Requests
$query = "SELECT * FROM sell_posts WHERE status = 'pending'";
$result = mysqli_query($connection, $query);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['approve']) || isset($_POST['reject'])) {
        $post_id = intval($_POST['post_id']); // Prevent SQL injection
        $new_status = isset($_POST['approve']) ? 'approved' : 'rejected';

        // Use prepared statements to prevent SQL injection
        $stmt = $connection->prepare("UPDATE sell_posts SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $post_id);
        $stmt->execute();
        $stmt->close();

        // Redirect to refresh the page
        header("Location: manage-requests.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Sell Post Requests</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Pending Sell Post Requests</h2>
    <table>
        <tr>
            <th>Item Name</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['item_name']); ?></td>
            <td><?php echo htmlspecialchars($row['description']); ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="post_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" name="approve" class="btn">Approve</button>
                    <button type="submit" name="reject" class="btn danger">Reject</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
