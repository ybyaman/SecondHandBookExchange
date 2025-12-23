<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// CHECK IF USER IS ADMIN
$sqlAdmin = "SELECT * FROM users WHERE id = ? AND role = 'admin'";
$stmtAdmin = $conn->prepare($sqlAdmin);
$stmtAdmin->execute([$user_id]);
$adminUser = $stmtAdmin->fetch(PDO::FETCH_ASSOC);

if (!$adminUser) {
    header("Location: profile.php");
    exit();
}

$full_name = $_SESSION['user_name'] ?? 'Admin';

// GET TOTAL BOOKS COUNT
$sqlTotalBooks = "SELECT COUNT(*) as total FROM books";
$stmtTotalBooks = $conn->prepare($sqlTotalBooks);
$stmtTotalBooks->execute();
$totalBooks = $stmtTotalBooks->fetch(PDO::FETCH_ASSOC);

// GET ACTIVE USERS COUNT
$sqlActiveUsers = "SELECT COUNT(*) as total FROM users";
$stmtActiveUsers = $conn->prepare($sqlActiveUsers);
$stmtActiveUsers->execute();
$activeUsers = $stmtActiveUsers->fetch(PDO::FETCH_ASSOC);

// GET ALL BOOK POSTS
$sqlAllBooks = "SELECT books.*, users.full_name, users.username 
                FROM books 
                JOIN users ON books.user_id = users.id 
                ORDER BY books.created_at DESC";
$stmtAllBooks = $conn->prepare($sqlAllBooks);
$stmtAllBooks->execute();
$allBooks = $stmtAllBooks->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Book Exchange</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
 
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-book-reader me-2"></i>Kitap Takas</a>
            <div class="d-flex align-items-center ms-auto gap-3">
                <a href="profile.php" class="nav-link-custom"><i class="fas fa-user-circle fa-lg"></i></a>
                <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt me-1"></i></a>
            </div>
        </div>
    </nav>
 
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="admin-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h2 class="mb-0 fw-bold text-dark"><i class="fas fa-shield-alt me-2 text-danger"></i>Admin Panel</h2>
                            <p class="text-muted mb-0 mt-2">Welcome, <?php echo htmlspecialchars($full_name); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center mt-4">
            <div class="col-md-12">
                <div class="row">
                    <!-- Total Books Card -->
                    <div class="col-md-6 mb-4">
                        <div class="stat-card">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-primary">
                                    <i class="fas fa-book fa-2x text-white"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="stat-label mb-0">Total Books</h6>
                                    <h2 class="stat-number mb-0"><?php echo $totalBooks['total']; ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Active Users Card -->
                    <div class="col-md-6 mb-4">
                        <div class="stat-card">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-success">
                                    <i class="fas fa-users fa-2x text-white"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="stat-label mb-0">Active Users</h6>
                                    <h2 class="stat-number mb-0"><?php echo $activeUsers['total']; ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center mt-4">
            <div class="col-md-12">
                <div class="books-section">
                    <h4 class="section-title mb-4"><i class="fas fa-list me-2"></i>Current Book Posts</h4>
                    
                    <?php if(count($allBooks) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover books-table">
                                <thead>
                                    <tr class="table-header">
                                        <th class="col-md-2">Book Title</th>
                                        <th class="col-md-2">Author</th>
                                        <th class="col-md-1">Condition</th>
                                        <th class="col-md-1">Price/Exchange</th>
                                        <th class="col-md-2">Posted By</th>
                                        <th class="col-md-2">Posted Date</th>
                                        <th class="col-md-2">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($allBooks as $book): ?>
                                        <tr>
                                            <td class="fw-bold"><?php echo htmlspecialchars($book['title']); ?></td>
                                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                                            <td>
                                                <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($book['book_condition']); ?></span>
                                            </td>
                                            <td>
                                                <?php if ($book['price'] > 0): ?>
                                                    <span class="badge bg-success"><?php echo $book['price']; ?> ₺</span>
                                                <?php else: ?>
                                                    <span class="badge bg-info">Exchange</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($book['full_name']); ?></strong>
                                                <br>
                                                <small class="text-muted">@<?php echo htmlspecialchars($book['username']); ?></small>
                                            </td>
                                            <td>
                                                <small><?php echo date('d/m/Y H:i', strtotime($book['created_at'])); ?></small>
                                            </td>
                                            <td>
                                                <a href="deleteBookAdmin.php?id=<?php echo $book['id']; ?>" class="btn btn-danger btn-sm rounded-pill" onclick="return confirm('Are you sure you want to delete this book? This action cannot be undone.');">
                                                    <i class="fas fa-trash-alt me-1"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-light text-center p-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No books posted yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
