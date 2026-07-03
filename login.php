<?php

require_once 'db.php';
header("Count-Type: application/json; charset=UTF-8");


$user = $_POST['username'] ?? null;
$pass = $_POST['password'] ?? null;

$response = array();


if (empty($user) || empty($pass)) {
    $response["status"] = "error";
    $response["message"] = "Lütfen kullanıcı adı veya şifreyi girin.";
    echo json_encode($response);
    exit();
}

try {

    $query = $db->prepare("SELECT * FROM users WHERE username = :username");
    $query->bindParam(":username", $user);
    $query->execute();



    $row = $query->fetch(PDO::FETCH_ASSOC);


    if ($row) {

        if (password_verify($pass, $row['password'])) {


            $response["status"] = "success";
            $response["message"] = "Giriş başarılı. Hoş geldiniz!";
            $response["user_id"] = $row['id'];
            $response["username"] = $row['username'];
        } else {

            $response["status"] = "error";
            $response["message"] = "Hatalı şifre girdiniz";
        }
    } else {

        $response["status"] = "error";
        $response["message"] = "kullanıcı bulunamadı";
    }
} catch (PDOException $e) {
    $response["status"] = "error";
    $response["message"] = "Sistemsel bir hata oluştu: " . $e->getMessage();
}


echo json_encode($response);
