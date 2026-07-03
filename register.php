<?php
require_once 'db.php';
header("Content-Type: application/json; charset=UTF-8");

$user = $_POST['username'] ?? null;
$email = $_POST['email'] ?? null;
$pass = $_POST['password'] ?? null;

$response = array();

if (empty($user) || empty($email) || empty($pass)) {
    $response["status"] = "error";
    $response["message"] = "Lütfen tüm alanları doldurun.";
    echo json_encode($response);
    exit();
}

try {

    $checkQuery = $db->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
    $checkQuery->bindParam(':username', $user);
    $checkQuery->bindParam(':email', $email);
    $checkQuery->execute();


    if ($checkQuery->rowCount() > 0) {
        $response["status"] = "error";
        $response["message"] = "Bu kullanıcı adı veya e-posta adresi zaten kullanımda!";
        echo json_encode($response);
        exit();
    }


    $hashed_password = password_hash($pass, PASSWORD_BCRYPT);

    $query = $db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
    $query->bindParam(':username', $user);
    $query->bindParam(':email', $email);
    $query->bindParam(':password', $hashed_password);

    if ($query->execute()) {
        $response["status"] = "success";
        $response["message"] = "Kayıt başarıyla oluşturuldu.";
    } else {
        $response["status"] = "error";
        $response["message"] = "Kayıt esnasında bir hata oluştu.";
    }
} catch (PDOException $e) {
    $response["status"] = "error";
    $response["message"] = "Veri tabanı hatası: " . $e->getMessage();
}

echo json_encode($response);
