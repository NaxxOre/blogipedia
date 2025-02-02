<?php
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($connection, $_POST['title']);
    $fields = json_encode($_POST['fields']); // Store fields as JSON
    $author_id = 1; // Modify this based on logged-in user

    $query = "INSERT INTO form (title, fields, author_id) VALUES ('$title', '$fields', '$author_id')";
    $result = mysqli_query($connection, $query);

    if ($result) {
        header("Location: add-business-post.php?form_created=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Custom Form</title>
    <script>
        function addField() {
            const container = document.getElementById("fields-container");
            const input = document.createElement("input");
            input.type = "text";
            input.name = "fields[]";
            input.placeholder = "Enter field name";
            container.appendChild(input);
            container.appendChild(document.createElement("br"));
        }
    </script>
</head>
<body>

<h2>Create Custom Form</h2>

<form action="cusform.php" method="POST">
    <label>Form Title:</label>
    <input type="text" name="title" required>

    <label>Fields:</label>
    <div id="fields-container">
        <input type="text" name="fields[]" placeholder="Enter field name">
    </div>
    <button type="button" onclick="addField()">Add Another Field</button>

    <button type="submit">Save Form</button>
</form>

</body>
</html>
