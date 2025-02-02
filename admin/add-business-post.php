<?php
require '../config/database.php';

// Fetch available forms
$query = "SELECT * FROM form";
$result = mysqli_query($connection, $query);
$forms = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Handle errors (if any)
$title_error = $company_name_error = $body_error = $thumbnail_error = "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Business Post</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h2>Add Business Post</h2>

<!-- Link to Create a Custom Form -->
<a href="cusform.php" class="btn btn-primary">Create Custom Form</a>

<form action="add-business-logic.php" method="POST" enctype="multipart/form-data">
    <label>Title:</label>
    <input type="text" name="title" required>
    
    <label>Company Name:</label>
    <input type="text" name="company_name" required>
    
    <label>Body:</label>
    <textarea name="body" required></textarea>
    
    <label>Thumbnail:</label>
    <input type="file" name="thumbnail" required>
    
    <label>Select Form:</label>
    <select name="form_id">
        <option value="">No Custom Form</option>
        <?php foreach ($forms as $form) : ?>
            <option value="<?= $form['id']; ?>"><?= htmlspecialchars($form['title']); ?></option>
        <?php endforeach; ?>
    </select>
    
    <button type="submit" name="submit">Add Post</button>
</form>

</body>
</html>