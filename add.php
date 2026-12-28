<?php
<<<<<<< HEAD
require __DIR__ . '/auth_check.php';
=======
>>>>>>> 72be024bf4e7245cd9f3f6acc4fb15419071ad20
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
$errors = [];
$course = ['title' => '', 'description' => '', 'level' => 'Beginner', 'weeks' => '', 'tag' => '', 'link' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $course = validateCourse($_POST, $errors);
  $imageFile = saveUpload($errors);
  if (!$errors) {
    try {
      $stmt = $pdo->prepare('INSERT INTO studyhub_courses (title, description, level, weeks, tag, link, image)
                             VALUES (:title, :description, :level, :weeks, :tag, :link, :image)');
      $stmt->execute($course + ['image' => $imageFile]);
      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      deleteImage($imageFile);
      error_log($e->getMessage());
      $errors[] = 'The record could not be saved. Please try again.';
    }
  }
}
$button = 'Add';
require __DIR__ . '/header.php';
?>
<div class="form-page"><main class="form-card">
  <h2>Add Course</h2>
  <?php require __DIR__ . '/form.php'; ?>
</main></div>
<?php require __DIR__ . '/footer.php'; ?>
