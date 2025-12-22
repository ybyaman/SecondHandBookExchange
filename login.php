<?php
session_start();
include 'db.php';

// Eğer zaten giriş yapmışsa direkt profile gitsin
if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit();
}

// Form gönderildi mi? (POST İşlemi)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kullanici = $_POST['username'];
    $sifre = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$kullanici]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($sifre, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        header("Location: profile.php"); 
        exit();
    } else {
        $error = "Incorrect username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap - Kitap Takas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-book-reader me-2"></i>Kitap Takas</a>
            <a href="index.php" class="nav-link-custom"><i class="fas fa-arrow-left me-1"></i> Home Page</a>
        </div>
    </nav>

    <div class="main-content container">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card">
                <div class="login-header">
                    <i class="fas fa-user-circle fa-4x mb-3"></i>
                    <h4>Welcome!</h4>
                    <p class="mb-0 opacity-75">Log in to your account</p>
                </div>
                <div class="card-body p-4">
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">NICKNAME</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user text-warning"></i></span>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock text-warning"></i></span>
                                <input type="password" class="form-control" id="txtSifre" name="password" required>
                                <span class="input-group-text" onclick="sifreGoster()" style="cursor:pointer;">
                                    <i class="fas fa-eye" id="eyeIcon"></i>
                                </span>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-brand shadow-sm">Log In</button>
                        </div>

                        <div class="text-center">
                            <span class="text-muted">Don't you have an account?</span>
                            <a href="signup.php" class="text-brand">Sign Up</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function sifreGoster() {
            const input = document.getElementById('txtSifre');
            const icon = document.getElementById('eyeIcon');
            if (input.type === "password") { input.type = "text"; icon.className = "fas fa-eye-slash"; } 
            else { input.type = "password"; icon.className = "fas fa-eye"; }
        }
    </script>
</body>
</html>