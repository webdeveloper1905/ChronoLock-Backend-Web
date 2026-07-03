<?php
require_once 'db.php';
header("Content-Type: application/json; charset=UTF-8");


$user_id     = $_POST['user_id'] ?? null;
$title       = $_POST['title'] ?? null;
$message     = $_POST['message'] ?? null;
$unlock_date = $_POST['unlock_date'] ?? null;

$response = array();


if (empty($user_id) || empty($title) || empty($message) || empty($unlock_date)) {
    $response["status"] = "error";
    $response["message"] = "Lütfen tüm alanları doldurun.";
    echo json_encode($response);
    exit();
}

try {

    $query = $db->prepare("INSERT INTO capsules (user_id, title, message, unlock_date) VALUES (:user_id, :title, :message, :unlock_date)");


    $query->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $query->bindParam(':title', $title);
    $query->bindParam(':message', $message);
    $query->bindParam(':unlock_date', $unlock_date);


    if ($query->execute()) {
        $response["status"] = "success";
        $response["message"] = "Zaman kapsülünüz başarıyla kilitlendi!";
    } else {
        $response["status"] = "error";
        $response["message"] = "Kapsül oluşturulurken bir hata oluştu.";
    }
} catch (PDOException $e) {
    $response["status"] = "error";
    $response["message"] = "Sistemsel bir hata: " . $e->getMessage();
}

echo json_encode($response);
