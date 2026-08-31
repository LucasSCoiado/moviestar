<?php

require_once("templates/header.php");
require_once("models/User.php");
require_once("dao/UserDAO.php");

$user = new User();
$userDao = new UserDao($conn, $BASE_URL);

$type = filter_input(INPUT_POST, "type");

if ($type === "update") {
    $userData = $userDao->verifyToken();

    $name = filter_input(INPUT_POST, "name");
    $lastname = filter_input(INPUT_POST, "lastname");
    $email = filter_input(INPUT_POST, "email");
    $bio = filter_input(INPUT_POST, "bio");



    $userData->name = $name;
    $userData->lastname = $lastname;
    $userData->email = $email;
    $userData->bio = $bio;

    if (isset($_FILES["image"]) && !empty($_FILES["image"]["tmp_name"])) {

        $image = $_FILES["image"];
        $imageTypes = ["image/jpeg", "image/jpg", "image/png"];
        $jpgArray = ["image/jpeg", "image/jpg"];
        if (in_array($image["type"], $imageTypes)) {
            if (in_array($image["type"], $jpgArray)) {
                $imageFile = imagecreatefromjpeg($image["tmp_name"]);
            } else {
                $imageFile = imagecreatefrompng($image["tmp_name"]);
            }
            $imageName = $user->imageGenerateName();
            
            // salva a imagem (converte PNG para JPEG quando necessário)
            imagejpeg($imageFile, __DIR__ . "/img/users/" . $imageName, 100);
            imagedestroy($imageFile);

            $userData->image = $imageName;
        } else {
            $message->setMessage("Tipo inválido de imagem, insira png, jpg ou jpeg!", "error", "back");
        }
    }

    $userDao->update($userData);
} else if ($type === "changepassword") {
} else {
    $message->setMessage("Informações inválidas!", "error", "index.php");
}
