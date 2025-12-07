<?php

const MB = 1048576;

function filterRequest($request)
{
  return htmlspecialchars(strip_tags($_POST[$request]));
}

function uploadImage($imageRequest)
{
  global $errorMessage;
  $errorMessage = [];
  $image = $_FILES[$imageRequest];
  if ($image['error'] !== 0) {
    $errorMessage[] = 'file_error';
    return $errorMessage;
  }
  $imageName = $image['name'];
  $imageTmpName = $image['tmp_name'];
  $imageSize = $image['size'];

  $allowExt = ["jpg", "jpeg", "png", "gif", "webp", "bmp", "wbmp"];

  $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

  if (empty($imageName)) {
    $errorMessage[] = "empty";
  }
  if (!in_array($imageExt, $allowExt)) {
    $errorMessage[] = "ext";
  }
  if ($imageSize > 10 * MB) {
    $errorMessage[] = "size";
  }
  if (empty($errorMessage)) {
    $newName = uniqid() . "." . $imageExt;
    move_uploaded_file($imageTmpName, "../upload/$newName");
    return $newName;
  } else {
    return $errorMessage;
  }
}


function deleteImage($dir, $imageName)
{
  if (file_exists("$dir/$imageName")) {
    unlink("$dir/$imageName");
  }
} {
  function checkAuthenticate()
  {
    if (isset($_SERVER['PHP_AUTH_USER'])  && isset($_SERVER['PHP_AUTH_PW'])) {

      if ($_SERVER['PHP_AUTH_USER'] != "nezar" ||  $_SERVER['PHP_AUTH_PW'] != "nezar12345") {
        header('WWW-Authenticate: Basic realm="My Realm"');
        header('HTTP/1.0 401 Unauthorized');
        echo 'Page Not Found';
        exit;
      }
    } else {
      exit;
    }
  }
}
