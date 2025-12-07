<?php

include "../connect.php";

$category_id = filterRequest("category_id");

$stm = $con->prepare("SELECT `note_image` FROM `notes` WHERE `c_id` = ?");
$stm->execute([$category_id]);
$notes = $stm->fetchAll(PDO::FETCH_ASSOC);

foreach ($notes as $note) {
  if (!empty($note['note_image'])) {
    deleteImage("../upload", $note['note_image']);
  }
}

$stm = $con->prepare("DELETE FROM `categories` WHERE `category_id` = ?");
$stm->execute([$category_id]);

$count = $stm->rowCount();

if ($count > 0) {
  echo json_encode(['status' => 'success']);
} else {
  echo json_encode(['status' => 'failed']);
}
