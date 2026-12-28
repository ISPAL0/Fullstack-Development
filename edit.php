<?php
<<<<<<< HEAD
require __DIR__ . '/auth_check.php';
=======
>>>>>>> 72be024bf4e7245cd9f3f6acc4fb15419071ad20
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT title, description, level, weeks, tag, link, image FROM studyhub_courses WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) exit('Record not found.');
$course = $record;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $course = validateCourse($_POST, $errors);
  $imageFile = saveUpload($errors);
  if (!$errors) {
    try {
      // COALESCE keeps the current image when no new file was chosen
      $stmt = $pdo->prepare('UPDATE studyhub_courses SET title = :title, description = :description, level = :level,
        weeks = :weeks, tag = :tag, link = :link, image = COALESCE(:image, image) WHERE id = :id');
      $stmt->execute($course + ['image' => $imageFile, 'id' => $id]);
      if ($imageFile !== null) deleteImage($record['image']);
      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      deleteImage($imageFile);
      error_log($e->getMessage());
      $errors[] = 'The record could not be saved. Please try again.';
    }
  }
}
$button = 'Save changes';
require __DIR__ . '/header.php';
?>
<div class="form-page"><main class="form-card">
  <h2>Edit Course</h2>
  <?php require __DIR__ . '/form.php'; ?>
</main></div>
<?php require __DIR__ . '/footer.php'; ?>
