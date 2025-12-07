<?php

include "../connect.php";

$category_name = filterRequest("name");
$user_id = filterRequest("user_id");

$checkCategory = $con->prepare("SELECT `category_name` FROM `categories` WHERE `category_name` = ? AND `u_id` = ? LIMIT 1");
$checkCategory->execute([$category_name, $user_id]);

if ($checkCategory->rowCount() > 0) {
  echo json_encode(['status' => 'category_exist']);
  exit;
}

$stm = $con->prepare("INSERT INTO `categories`(`category_name`, `u_id`) VALUES (?, ?)");
$stm->execute([$category_name, $user_id]);

$count = $stm->rowCount();

if ($count > 0) {
  echo json_encode(['status' => 'success']);
} else {
  echo json_encode(['status' => 'failed']);
}
