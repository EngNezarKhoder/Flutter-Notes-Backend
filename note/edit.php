<?php

include "../connect.php";

$note_title = filterRequest("title");
$note_content = filterRequest("content");
$note_id = filterRequest("id");
$note_image = filterRequest("note_image");

if (isset($_FILES['file'])) {
  deleteImage("../upload", $note_image);
  $note_image = uploadImage("file");
}

$stm = $con->prepare("UPDATE `notes` SET `note_title`= ?, `note_content`= ?, `note_image` = ? WHERE `note_id` = ?");
$stm->execute([$note_title, $note_content, $note_image, $note_id]);

$count = $stm->rowCount();

if ($count > 0) {
  echo json_encode(['status' => 'success']);
} else {
  echo json_encode(['status' => 'failed']);
}
