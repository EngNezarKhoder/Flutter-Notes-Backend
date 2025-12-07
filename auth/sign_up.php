<?php

include "../connect.php";

$username = filterRequest('username');
$email = filterRequest('email');
$password = password_hash(filterRequest('password'), PASSWORD_DEFAULT);

$checkEmail = $con->prepare("SELECT * FROM `users` WHERE `user_email` = ? LIMIT 1");
$checkEmail->execute([$email]);

if ($checkEmail->rowCount() > 0) {
  echo json_encode(['status' => 'email_exist']);
  exit;
}

$stm = $con->prepare("INSERT INTO `users`(`user_name`, `user_email`, `user_password`) VALUES (?, ?, ?)");
$stm->execute([$username, $email, $password]);
$count = $stm->rowCount();

if ($count > 0) {
  echo json_encode(['status' => 'success']);
} else {
  echo json_encode(['status' => 'failed']);
}
