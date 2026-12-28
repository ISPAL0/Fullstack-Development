<?php
<<<<<<< HEAD
require __DIR__ . '/auth_check.php';
=======
>>>>>>> 72be024bf4e7245cd9f3f6acc4fb15419071ad20
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT title, image FROM studyhub_courses WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) exit('Record not found.');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $del = $pdo->prepare('DELETE FROM studyhub_courses WHERE id = :id');
    $del->execute(['id' => $id]);
    deleteImage($record['image']);
    header('Location: index.php');
    exit;
  } catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'This record could not be deleted.';
  }
}
require __DIR__ . '/header.php';
?>
<div class="form-page"><main class="form-card">
  <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
  <p>Are you sure you want to delete <strong><?= e($record['title']) ?></strong>?</p>
  <form method="post">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
  </form>
</main></div>
<?php require __DIR__ . '/footer.php'; ?>
