<?php

include "../connect.php";

$note_title = filterRequest("title");
$note_content = filterRequest("content");
$category_id = filterRequest("id");
$imageName = uploadImage("file");

if (is_array($imageName)) {
  $errors = [];
  foreach ($imageName as $error) {
    switch ($error) {
      case 'file_error':
        $errors[] = 'file_error';
        break;
      case 'empty':
        $errors[] = 'empty';
        break;
      case 'ext':
        $errors[] = 'ext';
        break;
      case 'size':
        $errors[] = 'size';
        break;
    }
  }
  echo json_encode(['status' => 'error', 'errors' => $errors]);
} else {
  $stm = $con->prepare("INSERT INTO `notes`(`note_title`, `note_content`, `note_image`, `c_id`) VALUES (?, ?, ?, ?)");
  $stm->execute([$note_title, $note_content, $imageName, $category_id]);

  $count = $stm->rowCount();

  if ($count > 0) {
    echo json_encode(['status' => 'success']);
  } else {
    echo json_encode(['status' => 'failed']);
  }
}
