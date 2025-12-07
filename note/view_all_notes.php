<?php
include "../connect.php";

try {
  $user_id = filterRequest("id");
  $stm = $con->prepare("SELECT `note_title`, `note_content`, `note_image`
                                FROM `notes` JOIN `categories`
                                ON `c_id` = `categories`.`category_id`
                                WHERE `categories`.`u_id` = ?");
  $stm->execute([$user_id]);
  $notes = $stm->fetchAll(PDO::FETCH_ASSOC);

  if (!empty($notes)) {
    echo json_encode(['status' => 'success', 'data' => $notes]);
  } else {
    echo json_encode(['status' => 'empty']);
  }
} catch (Exception $e) {
  echo json_encode(['status' => 'failed']);
}
