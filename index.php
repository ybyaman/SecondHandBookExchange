<?php
session_start();
include 'db.php';

$aranan = "";
$params = [];

// SORGUCU GÜNCELLEMESİ:
// "is_sold" adında sanal bir sütun oluşturuyoruz.
// Eğer bu kitap için 'accepted' (kabul edilmiş) bir teklif varsa is_sold değeri 0'dan büyük olacaktır.
$sql = "SELECT books.*, users.full_name, users.username,
        (SELECT COUNT(*) FROM offers WHERE offers.requested_book_id = books.id AND offers.status = 'accepted') AS is_sold
        FROM books 
        JOIN users ON books.user_id = users.id";

// Arama Filtresi
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $aranan = htmlspecialchars($_GET['search']);
    $sql .= " WHERE books.title LIKE ? OR books.author LIKE ?";
    $params[] = "%$aranan%";
    $params[] = "%$aranan%";
}

$sql .= " ORDER BY books.created_at DESC";

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $kitaplar = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Veri çekme hatası: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitap Takas</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-book-reader me-2"></i>Kitap Takas
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="fas fa-bars"></span>
            </button>

            <div class="collapse navbar-collapse" id="navContent">
                
                <div class="search-container">
                    <form action="index.php" method="GET">
                        <div class="search-input-group">
                            <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
                            <input type="text" name="search" class="search-input" 
                                   placeholder="Search by book, author, or category..." 
                                   value="<?php echo $aranan; ?>">
                        </div>
                    </form>
                </div>

                <div class="d-flex align-items-center ms-auto mt-3 mt-lg-0">
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="profile.php" class="nav-link-custom me-3">
                            <i class="fas fa-user-circle fa-lg me-2"></i> My Profile
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="nav-link-custom">Log In</a>
                    <?php endif; ?>

                    <a href="<?php echo isset($_SESSION['user_id']) ? 'addBook.php' : 'login.php'; ?>" class="btn btn-brand">
                        <i class="fas fa-camera"></i> Add Book
                    </a>

                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <?php if(empty($aranan)): ?>
        <div class="hero-section">
            <h1 class="display-4 fw-bold">Don't let the books gather dust on the shelf!</h1>
            <p class="lead opacity-75"><b>Share the books you've read and get new ones for free!</b></p>
            <div class="mt-4">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="addBook.php" class="btn btn-warning btn-lg px-5 fw-bold">Start Now!</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-warning btn-lg px-5 fw-bold">Start Now!</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark">
                <?php if(!empty($aranan)): ?>
                    <i class="fas fa-search me-2 text-warning"></i>"<?php echo $aranan; ?>" sonuçları
                <?php else: ?>
                    <i class="fas fa-fire me-2 text-warning"></i>Showcase Ads
                <?php endif; ?>
            </h4>
            
            <?php if(!empty($aranan)): ?>
                <a href="index.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Clean Filter</a>
            <?php endif; ?>
        </div>
        
        <div class="row">
            <?php if (count($kitaplar) > 0): ?>
                <?php foreach ($kitaplar as $kitap): ?>
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <div class="card h-100 shadow-sm">
                            
                            <?php 
                                $resimYolu = !empty($kitap['image_url']) ? $kitap['image_url'] : 'https://via.placeholder.com/250x350?text=Resim+Yok';
                            ?>
                            <div style="position: relative;">
                                <img src="<?php echo htmlspecialchars($resimYolu); ?>" 
                                     class="card-img-top" 
                                     alt="Kitap"
                                     onerror="this.onerror=null;this.src='https://via.placeholder.com/250x350?text=Resim+Yok';">
                                
                                <span class="badge bg-dark position-absolute top-0 start-0 m-2 bg-opacity-75">
                                    <?php echo htmlspecialchars($kitap['book_condition']); ?>
                                </span>

                                <span class="badge bg-success position-absolute bottom-0 end-0 m-2 shadow">
                                    <?php echo ($kitap['price'] > 0) ? number_format($kitap['price'], 2) . ' ₺' : 'Sadece Takas'; ?>
                                </span>
                            </div>
                            
                            <div class="card-body d-flex flex-column p-3">
                                <h5 class="card-title text-dark"><?php echo htmlspecialchars($kitap['title']); ?></h5>
                                <p class="text-muted small mb-2 text-truncate">
                                    <?php echo htmlspecialchars($kitap['author']); ?>
                                </p>
                                
                                <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                                    <small class="text-muted" style="font-size: 0.75rem;">
                                        <i class="fas fa-user-circle me-1"></i><?php echo htmlspecialchars($kitap['username']); ?>
                                    </small>
                                </div>
                                
                                <?php if ($kitap['is_sold'] > 0): ?>
                                    <button class="btn btn-sold w-100 mt-3 btn-sm" disabled>
                                        <i class="fas fa-check-circle me-1"></i> Sold
                                    </button>
                                <?php else: ?>
                                    <a href="offer.php?book_id=<?php echo $kitap['id']; ?>" class="btn btn-brand w-100 mt-3 btn-sm">
                                        Offer / Contact
                                    </a>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-light text-center py-5 border rounded-3">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5>No Results Found</h5>
                        <p class="text-muted">There are no books matching your criteria at the moment.</p>
                        <a href="index.php" class="btn btn-outline-warning text-dark rounded-pill">See All Books</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="bg-white text-center py-4 mt-5 border-top">
        <div class="container">
            <p class="mb-0 text-muted small">© 2025 Kitap Takas Platformu - Öğrenci Projesi</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>