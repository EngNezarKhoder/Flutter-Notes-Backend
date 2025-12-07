<?php
include "../connect.php";

try {
  $user_id = filterRequest("id");

  $stm = $con->prepare("SELECT * FROM `categories` WHERE `u_id` = ?");
  $stm->execute([$user_id]);
  $categories = $stm->fetchAll(PDO::FETCH_ASSOC);

  if (!empty($categories)) {
    echo json_encode(['status' => 'success', 'data' => $categories]);
  } else {
    echo json_encode(['status' => 'empty']);
  }
} catch (Exception $e) {
  echo json_encode(['status' => 'failed']);
}
