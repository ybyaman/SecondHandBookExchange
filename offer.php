<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Önce giriş yapmalısınız.'); window.location.href='login.php';</script>";
    exit();
}

$my_id = $_SESSION['user_id'];

if (!isset($_GET['book_id'])) {
    header("Location: index.php");
    exit();
}

$requested_book_id = $_GET['book_id'];

// GÜVENLİK KONTROLÜ: Kitap daha önce satıldı mı/takaslandı mı?
$sqlCheckSold = "SELECT COUNT(*) FROM offers WHERE requested_book_id = ? AND status = 'accepted'";
$stmtCheck = $conn->prepare($sqlCheckSold);
$stmtCheck->execute([$requested_book_id]);
$isSold = $stmtCheck->fetchColumn();

if ($isSold > 0) {
    echo "<script>alert('Bu kitap için satış/takas işlemi tamamlanmıştır. Yeni teklif verilemez.'); window.location.href='index.php';</script>";
    exit();
}
// -----------------------------------------------------------------

// İstenen Kitap
$sqlTarget = "SELECT books.*, users.full_name, users.id as owner_id FROM books JOIN users ON books.user_id = users.id WHERE books.id = ?";
$stmtTarget = $conn->prepare($sqlTarget);
$stmtTarget->execute([$requested_book_id]);
$targetBook = $stmtTarget->fetch(PDO::FETCH_ASSOC);

if (!$targetBook) { die("Kitap bulunamadı."); }
if ($targetBook['owner_id'] == $my_id) { echo "<script>alert('Kendi kitabına teklif veremezsin!'); window.location.href='index.php';</script>"; exit(); }

// Benim Kitaplarım
$sqlMyBooks = "SELECT * FROM books WHERE user_id = ?";
$stmtMyBooks = $conn->prepare($sqlMyBooks);
$stmtMyBooks->execute([$my_id]);
$myBooks = $stmtMyBooks->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $offer_type = $_POST['offer_type']; // 'swap' veya 'cash'
    $message = $_POST['message'];
    $receiver_id = $targetBook['owner_id'];
    
    $offered_book_id = null;
    $offer_amount = null;

    if ($offer_type == 'swap') {
        if (empty($_POST['offered_book_id'])) {
            echo "<script>alert('Lütfen takas edilecek bir kitap seçin.');</script>";
        } else {
            $offered_book_id = $_POST['offered_book_id'];
        }
    } else {
        // Nakit/Satın Alma teklifi
        $offer_amount = !empty($_POST['offer_amount']) ? $_POST['offer_amount'] : 0;
    }

    if (($offer_type == 'swap' && $offered_book_id) || $offer_type == 'cash') {
        $sqlInsert = "INSERT INTO offers (sender_id, receiver_id, requested_book_id, offered_book_id, offer_amount, message) VALUES (?, ?, ?, ?, ?, ?)";
        try {
            $stmtInsert = $conn->prepare($sqlInsert);
            $stmtInsert->execute([$my_id, $receiver_id, $requested_book_id, $offered_book_id, $offer_amount, $message]);
            echo "<script>alert('Teklifiniz ve mesajınız iletildi!'); window.location.href='profile.php';</script>";
        } catch (PDOException $e) {
            echo "Hata: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Teklif Ver - Kitap Takas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --brand-color: #fd7e14; }
        body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; padding-top: 80px; }
        .navbar { background-color: #fff !important; box-shadow: 0 1px 4px rgba(0,0,0,0.08); height: 70px; }
        .navbar-brand { color: var(--brand-color) !important; font-weight: 700; font-size: 1.5rem; }
        .btn-brand { background-color: var(--brand-color); color: white; border: none; padding: 10px 30px; }
        .btn-brand:hover { background-color: #e36b09; color: white; }
        
        /* Tab stilleri */
        .nav-pills .nav-link.active { background-color: var(--brand-color); }
        .nav-pills .nav-link { color: #555; font-weight: 600; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-book-reader me-2"></i>Kitap Takas</a>
            <div class="ms-auto"><a href="index.php" class="nav-link text-dark fw-bold">Vazgeç</a></div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card p-4 shadow-sm border-0">
                    <h3 class="text-center mb-4 fw-bold text-dark">Teklif Oluştur</h3>
                    
                    <div class="row align-items-start">
                        <div class="col-md-4 text-center border-end">
                            <h6 class="text-muted fw-bold mb-3">İSTEDİĞİN KİTAP</h6>
                            <?php $img = !empty($targetBook['image_url']) ? $targetBook['image_url'] : 'https://via.placeholder.com/150'; ?>
                            <img src="<?php echo $img; ?>" class="img-fluid rounded mb-3 shadow-sm" style="height: 200px; object-fit: cover;">
                            <h5 class="fw-bold"><?php echo htmlspecialchars($targetBook['title']); ?></h5>
                            <p class="text-brand fw-bold fs-5"><?php echo ($targetBook['price'] > 0) ? number_format($targetBook['price'], 2) . ' ₺' : 'Takaslık'; ?></p>
                            <p class="text-muted small">Sahibi: <?php echo htmlspecialchars($targetBook['full_name']); ?></p>
                        </div>

                        <div class="col-md-8 ps-md-5">
                            <h6 class="text-muted fw-bold mb-3">SENİN TEKLİFİN</h6>
                            
                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-swap-tab" data-bs-toggle="pill" data-bs-target="#pills-swap" type="button" onclick="setType('swap')"><i class="fas fa-exchange-alt me-2"></i>Kitap Takası</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-cash-tab" data-bs-toggle="pill" data-bs-target="#pills-cash" type="button" onclick="setType('cash')"><i class="fas fa-lira-sign me-2"></i>Satın Alma / Nakit</button>
                                </li>
                            </ul>

                            <form method="POST">
                                <input type="hidden" name="offer_type" id="offerTypeInput" value="swap">

                                <div class="tab-content" id="pills-tabContent">
                                    
                                    <div class="tab-pane fade show active" id="pills-swap">
                                        <div class="mb-3">
                                            <label class="form-label small text-muted">HANGİ KİTABINI VERECEKSİN?</label>
                                            <select class="form-select" name="offered_book_id">
                                                <option value="" selected disabled>Kitap Seç...</option>
                                                <?php foreach ($myBooks as $book): ?>
                                                    <option value="<?php echo $book['id']; ?>"><?php echo htmlspecialchars($book['title']); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <?php if(count($myBooks) == 0): ?>
                                                <div class="text-danger small mt-2">Takas edecek kitabın yok. "Satın Alma" sekmesini kullanabilirsin.</div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="pills-cash">
                                        <div class="mb-3">
                                            <label class="form-label small text-muted">TEKLİF TUTARIN (TL)</label>
                                            <div class="input-group">
                                                <input type="number" step="0.01" class="form-control" name="offer_amount" placeholder="Örn: 100">
                                                <span class="input-group-text">₺</span>
                                            </div>
                                            <div class="form-text text-muted">Satıcının istediği fiyat: <b><?php echo ($targetBook['price'] > 0) ? $targetBook['price'] . ' ₺' : 'Belirtilmemiş'; ?></b></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4 mt-3">
                                    <label class="form-label small text-muted">MESAJIN / İLETİŞİM BİLGİLERİN</label>
                                    <textarea class="form-control" name="message" rows="4" placeholder="Merhaba, kitabınla ilgileniyorum. Fiyatta anlaşabilir miyiz? Telefonum: 05..."></textarea>
                                    <div class="form-text">İletişim bilgilerinizi buraya yazabilirsiniz.</div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-brand">Teklifi Gönder</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function setType(type) {
            document.getElementById('offerTypeInput').value = type;
        }
    </script>
</body>
</html>