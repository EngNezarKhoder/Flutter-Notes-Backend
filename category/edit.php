<?php

include "../connect.php";

$category_name = filterRequest("category_name");
$category_id = filterRequest("category_id");

$stm = $con->prepare("UPDATE `categories` SET `category_name`= ? WHERE `category_id` = ?");
$stm->execute([$category_name, $category_id]);

$count = $stm->rowCount();

if ($count > 0) {
  echo json_encode(['status' => 'success']);
} else {
  echo json_encode(['status' => 'failed']);
}
