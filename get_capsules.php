<?php
require_once 'db.php';
header("Content-Type: application/json; charset=UTF-8");


$user_id = $_POST['user_id'] ?? null;

$response = array();

if (empty($user_id)) {
    $response["status"] = "error";
    $response["message"] = "Kullanıcı bilgisi alınamadı.";
    echo json_encode($response);
    exit();
}

try {

    $query = $db->prepare("SELECT * FROM capsules WHERE user_id = :user_id ORDER BY created_at DESC");
    $query->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $query->execute();


    $capsules = $query->fetchAll(PDO::FETCH_ASSOC);


    $today = date('Y-m-d');


    $processed_capsules = array();

    foreach ($capsules as $capsule) {

        if ($capsule['unlock_date'] > $today) {
            $capsule['is_opened'] = 0;
            $capsule['message'] = "Bu kapsül henüz kilitli! İçeriği görmek için zamanın gelmesini bekleyin.";
        } else {

            $capsule['is_opened'] = 1;
        }

        $processed_capsules[] = $capsule;
    }


    $response["status"] = "success";
    $response["capsules"] = $processed_capsules;
} catch (PDOException $e) {
    $response["status"] = "error";
    $response["message"] = "Veriler çekilirken hata oluştu: " . $e->getMessage();
}

echo json_encode($response);
