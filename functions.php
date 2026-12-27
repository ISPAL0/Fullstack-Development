<?php
const LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

function e($value) {
  return htmlspecialchars((string) $value);
}

function formatDuration($weeks) {
  return (int) $weeks === 1 ? '1 week' : $weeks . ' weeks';
}

// Reads the form and checks every field
function validateCourse($post, &$errors) {
  $course = [];
  foreach (['title', 'description', 'level', 'weeks', 'tag', 'link'] as $field) {
    $course[$field] = trim($post[$field] ?? '');
  }
  if ($course['title'] === '' || mb_strlen($course['title']) > 150) $errors[] = 'Title is required (maximum 150 characters).';
  if (mb_strlen($course['description']) > 500) $errors[] = 'Description is too long (maximum 500 characters).';
  if (!in_array($course['level'], LEVELS, true)) $errors[] = 'Choose a level.';
  if (filter_var($course['weeks'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 52]]) === false) $errors[] = 'Weeks must be a whole number from 1 to 52.';
  if (mb_strlen($course['tag']) > 50) $errors[] = 'Tag is too long (maximum 50 characters).';
  if ($course['link'] !== '' && (mb_strlen($course['link']) > 255 || !filter_var($course['link'], FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $course['link']))) $errors[] = 'Link must be a full http or https address.';
  return $course;
}

// Checks and moves the image. Returns the new file name, or null if none
function saveUpload(&$errors) {
  $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
  $file = $_FILES['file'] ?? null;
  if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) return null;

  if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['size'] > 2 * 1024 * 1024) {
    $errors[] = 'File is too large (maximum 2 MB).';
  } elseif ($file['error'] !== UPLOAD_ERR_OK) {
    $errors[] = 'The upload failed. Please try again.';
  } else {
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']); // real type, not the name
    if (!isset($allowed[$mime])) $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
  }
  if ($errors) return null;

  $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
  if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
    $errors[] = 'The image could not be saved.';
    return null;
  }
  return $name;
}

function deleteImage($name) {
  if (empty($name)) return;
  $path = __DIR__ . '/uploads/' . basename($name);
  if (is_file($path)) unlink($path);
}
