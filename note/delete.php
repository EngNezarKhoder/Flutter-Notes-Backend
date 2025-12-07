<?php

include "../connect.php";

$note_id = filterRequest("id");
$imageName = filterRequest("image_name");

$stm = $con->prepare("DELETE FROM `notes` WHERE `note_id` = ?");
$stm->execute([$note_id]);
$count = $stm->rowCount();

if ($count > 0) {
  deleteImage("../upload", $imageName);
  echo json_encode(['status' => 'success']);
} else {
  echo json_encode(['status' => 'failed']);
}
