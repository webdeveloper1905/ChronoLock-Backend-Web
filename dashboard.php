<?php
require_once 'db.php';

try {


    $userCount = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();


    $capsuleCount = $db->query("SELECT COUNT(*) FROM capsules")->fetchColumn();


    $openedCount = $db->query("SELECT COUNT(*) FROM capsules WHERE is_opened = 1")->fetchColumn();


    $stmt = $db->query("SELECT c.*, u.username FROM capsules c INNER JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC LIMIT 10");
    $capsules = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Veri tabanı hatası: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChronoLock - Admin Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card-counter {
            padding: 24px;
            border-radius: 12px;
            color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">🔒 ChronoLock Yönetim Paneli</a>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card-counter bg-primary">
                    <h5>Toplam Kullanıcı</h5>
                    <h2 class="display-5 fw-bold"><?php echo $userCount; ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-counter bg-success">
                    <h5>Toplam Kapsül</h5>
                    <h2 class="display-5 fw-bold"><?php echo $capsuleCount; ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-counter bg-warning">
                    <h5>Açılan Kapsüller</h5>
                    <h2 class="display-5 fw-bold"><?php echo $openedCount; ?></h2>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Sistemdeki Son Zaman Kapsülleri</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">ID</th>
                                <th>Oluşturan</th>
                                <th>Başlık</th>
                                <th>Mesaj</th>
                                <th>Açılış Tarihi</th>
                                <th class="pe-3">Durum</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($capsules) > 0): ?>
                                <?php foreach ($capsules as $capsule): ?>
                                    <tr>
                                        <td class="ps-3"><?php echo $capsule['id']; ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($capsule['username']); ?></td>
                                        <td><?php echo htmlspecialchars($capsule['title']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($capsule['message'], 0, 50)) . (strlen($capsule['message']) > 50 ? '...' : ''); ?></td>
                                        <td class="text-primary fw-bold"><?php echo $capsule['unlock_date']; ?></td>
                                        <td class="pe-3">
                                            <?php

                                            $today = date('Y-m-d');


                                            if ($capsule['is_opened'] == 1 || $capsule['unlock_date'] <= $today):
                                            ?>
                                                <span class="badge bg-success">Açıldı</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Kilitli</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Sistemde henüz hiç zaman kapsülü yok.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>