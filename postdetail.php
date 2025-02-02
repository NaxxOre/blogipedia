<?php
include "partials/header.php";

// Get post ID from URL
$post_id = $_GET['id'];

// Fetch post details from the database
$query = "SELECT * FROM posts WHERE id = $post_id";
$post = mysqli_fetch_assoc(mysqli_query($connection, $query));

// Fetch the job form associated with the post
$form_query = "SELECT * FROM job_forms WHERE id = " . $post['form_id'];
$form = mysqli_fetch_assoc(mysqli_query($connection, $form_query));

// If applying for the job (POST request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $applicant_name = $_POST['applicant_name'];
    $form_answers = $_POST['answers'];  // Array of answers

    // Save the application to the database
    $query = "INSERT INTO job_applications (post_id, applicant_name, form_answers) 
              VALUES ('$post_id', '$applicant_name', '" . implode(',', $form_answers) . "')";
    mysqli_query($connection, $query);

    $_SESSION['application-success'] = 'Your application has been submitted successfully.';
    header("Location: post-detail.php?id=$post_id");
    exit;
}
?>

<section class="dashboard">
    <div class="container dashboard__container">
        <h2><?= $post['title'] ?></h2>
        <p><?= $post['text'] ?></p>
        <img src="uploads/<?= $post['image'] ?>" alt="Post Image">
        <img src="uploads/<?= $post['thumbnail'] ?>" alt="Thumbnail">
        
        <!-- Job application form -->
        <?php if ($form): ?>
            <h3>Job Application</h3>
            <form action="post-detail.php?id=<?= $post_id ?>" method="POST">
                <input type="text" name="applicant_name" placeholder="Your Name" required>
                
                <?php
                $questions = mysqli_query($connection, "SELECT * FROM job_form_questions WHERE form_id = " . $form['id']);
                while ($question = mysqli_fetch_assoc($questions)):
                ?>
                    <textarea name="answers[]" placeholder="<?= $question['question_text'] ?>" required></textarea>
                <?php endwhile; ?>
                <button type="submit" class="btn">Apply for Job</button>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php
include "partials/footer.php";
?>
