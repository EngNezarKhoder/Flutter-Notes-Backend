<?php

include "../connect.php";

$email = filterRequest("email");
$password = filterRequest("password");

$stm = $con->prepare("SELECT * FROM `users` WHERE `user_email` = ?");
$stm->execute([$email]);
$user = $stm->fetch(PDO::FETCH_ASSOC);

if ($user) {
  if (password_verify($password, $user['user_password'])) {
    echo json_encode(['status' => 'success', 'data' => $user]);
  } else {
    echo json_encode(['status' => 'password']);
  }
} else {
  echo json_encode(['status' => 'account']);
}
