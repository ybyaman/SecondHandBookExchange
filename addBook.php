<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $publisher = $_POST['publisher'];
    $category = $_POST['category'];
    $condition = $_POST['book_condition'];
    // Fiyatı alıyoruz (Boşsa 0 kaydet)
    $price = !empty($_POST['price']) ? $_POST['price'] : 0;
    $description = $_POST['description'];

    $target_dir = "uploads/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

    $image_url = "";
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = $target_file;
        }
    }

    // SQL Sorgusuna 'price' eklendi
    $sql = "INSERT INTO books (user_id, title, author, publisher, category, book_condition, price, description, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_id, $title, $author, $publisher, $category, $condition, $price, $description, $image_url]);
        echo "<script>alert('Book added successfully!'); window.location.href='profile.php';</script>";
    } catch (PDOException $e) {
        echo "Hata: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Add Book - Book Exchange</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="addBook.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-book-reader me-2"></i>Kitap Takas</a>
            <div class="ms-auto">
                <a href="index.php" class="nav-link-custom"><i class="fas fa-arrow-left me-1"></i> Cancel</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mb-5">
                    <div class="card-header">
                        <h4 class="mb-0">Add New Book</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" enctype="multipart/form-data">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted">BOOK NAME</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small text-muted">AUTHOR</label>
                                    <input type="text" class="form-control" name="author" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small text-muted">PUBLISHER</label>
                                    <input type="text" class="form-control" name="publisher">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold small text-muted">CATEGORY</label>
                                    <select class="form-select" name="category">
                                        <option value="Roman">Roman</option>
                                        <option value="Bilim">Science</option>
                                        <option value="Tarih">History</option>.ok
                                        <option value="Eğitim">Education</option>
                                        <option value="Diğer">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold small text-muted">CONDITION</label>
                                    <select class="form-select" name="book_condition">
                                        <option value="Yeni Gibi">Like-new</option>
                                        <option value="Çok İyi">Great</option>
                                        <option value="İyi">İyi</option>
                                        <option value="İdare Eder">Tolarable</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold small text-muted">PRICE (TL)</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" class="form-control" name="price" placeholder="0.00" required>
                                        <span class="input-group-text">₺</span>
                                    </div>
                                    <div class="form-text" style="font-size: 11px;">You can enter 0 for the trade.</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted">EXPLANATION</label>
                                <textarea class="form-control" name="description" rows="3"></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold small text-muted">COVER PHOTO</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-brand">Save Book and Publish</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>