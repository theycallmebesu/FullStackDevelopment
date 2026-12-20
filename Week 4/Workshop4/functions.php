<?php

// Formats a number as "6 weeks" or "1 week"
function formatDuration($weeks) {
  return (int) $weeks === 1 ? "1 week" : (int) $weeks . " weeks";
}

// Adds up all the course lengths (array_reduce)
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course['duration'],
    0
  );
}

// Works out the <img src> for a course image.
// Starter courses store a path like "images/4.png"; uploads store just a file name.
function imageUrl($image) {
  return str_contains($image, '/') ? $image : 'uploads/' . rawurlencode($image);
}

// Validates and saves an uploaded image. Returns the new file name, or null.
// Any problems are added to $errors.
function saveUploadedImage($file, array &$errors) {
  $maxSize = 2 * 1024 * 1024; // 2 MB
  $allowed = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
  ];

  if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
    return null; // no file chosen is fine
  }
  if ($file['error'] !== UPLOAD_ERR_OK) {
    $errors[] = 'The upload failed. Please try again.';
    return null;
  }
  if ($file['size'] > $maxSize) {
    $errors[] = 'File is too large (maximum 2 MB).';
    return null;
  }

  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime  = $finfo->file($file['tmp_name']);
  if (!isset($allowed[$mime])) {
    $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
    return null;
  }

  $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
  if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
    $errors[] = 'The image could not be saved.';
    return null;
  }
  return $name;
}

// Deletes an uploaded image file (never touches the starter images in /images).
function deleteUploadedImage($image) {
  if (!empty($image) && !str_contains($image, '/')) {
    $path = __DIR__ . '/uploads/' . basename($image);
    if (is_file($path)) {
      unlink($path);
    }
  }
}
