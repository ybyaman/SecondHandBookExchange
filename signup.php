<?php
session_start();
include 'db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit();
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $adsoyad = $_POST['adsoyad'];
    $kullanici = $_POST['kullaniciadi'];
    $email = $_POST['email'];
    $sifre = $_POST['sifre'];
    $sifre2 = $_POST['sifre2'];

    // KONTROLLER
    if (strlen($sifre) < 8) {
        $error = "The password must be at least 8 characters long!";
    } elseif ($sifre !== $sifre2) {
        $error = "The passwords don't match!";
    } else {
        // Şifre uygunsa işle
        $sifre_hash = password_hash($sifre, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (full_name, username, email, password_hash) VALUES (?, ?, ?, ?)";
        
        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute([$adsoyad, $kullanici, $email, $sifre_hash]);
            $success = "Registration successful! You can log in.";
        } catch (PDOException $e) {
            // E-posta veya kullanıcı adı çakışması hatası olabilir
            if ($e->getCode() == 23000) {
                $error = "This username or email address is already registered.";
            } else {
                $error = "A registration error occurred.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol - Kitap Takas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="signup.css">
</head>
<body>
 
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-book-reader me-2"></i>Kitap Takas</a>
            <a href="index.php" class="nav-link-custom"><i class="fas fa-arrow-left me-1"></i> Home Page</a>
        </div>
    </nav>
 
    <div class="main-content container">
        <div class="col-md-6 col-lg-5">
            <div class="card register-card">
                <div class="register-header">
                    <i class="fas fa-user-plus fa-4x mb-3"></i>
                    <h4>Create New Membership</h4>
                    <p class="mb-0 opacity-75">Join the world of book swapping!</p>
                </div>
                <div class="card-body p-4">
                    
                    <?php if($success): ?>
                        <div class="alert alert-success text-center">
                            <?php echo $success; ?> <br> <a href="login.php" class="alert-link">Log In</a>
                        </div>
                    <?php endif; ?>

                    <?php if($error): ?>
                        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">NAME SURNAME</label>
                            <input type="text" class="form-control" name="adsoyad" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">NICKNAME</label>
                            <input type="text" class="form-control" name="kullaniciadi" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">E-MAIL</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">PASSWORD</label>
                            <input type="password" class="form-control" name="sifre" required minlength="8" placeholder="En az 8 karakter">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">PASSWORD (AGAIN)</label>
                            <input type="password" class="form-control" name="sifre2" required minlength="8">
                        </div>
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-brand shadow-sm">Sign Up</button>
                        </div>
                        <div class="text-center">
                            <span class="text-muted">Do you already have an account?</span>
                            <a href="login.php" class="text-brand">Log In</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>