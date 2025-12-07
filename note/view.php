<?php
include "../connect.php";

try {
  $category_id = filterRequest("id");

  $stm = $con->prepare("SELECT * FROM `notes` WHERE `c_id` = ?");
  $stm->execute([$category_id]);
  $notes = $stm->fetchAll(PDO::FETCH_ASSOC);

  if (!empty($notes)) {
    echo json_encode(['status' => 'success', 'data' => $notes]);
  } else {
    echo json_encode(['status' => 'empty']);
  }
} catch (Exception $e) {
  echo json_encode(['status' => 'failed']);
}
