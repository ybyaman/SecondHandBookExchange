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

// Check if book ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$book_id = $_GET['id'];

try {
    // Get book info first (for logging or verification)
    $sqlBook = "SELECT * FROM books WHERE id = ?";
    $stmtBook = $conn->prepare($sqlBook);
    $stmtBook->execute([$book_id]);
    $book = $stmtBook->fetch(PDO::FETCH_ASSOC);

    if (!$book) {
        header("Location: admin.php");
        exit();
    }

    // Delete related offers first
    $sqlDeleteOffers = "DELETE FROM offers WHERE offered_book_id = ? OR requested_book_id = ?";
    $stmtDeleteOffers = $conn->prepare($sqlDeleteOffers);
    $stmtDeleteOffers->execute([$book_id, $book_id]);

    // Delete the book
    $sqlDeleteBook = "DELETE FROM books WHERE id = ?";
    $stmtDeleteBook = $conn->prepare($sqlDeleteBook);
    $stmtDeleteBook->execute([$book_id]);

    // Redirect back to admin panel
    header("Location: admin.php?deleted=success");
    exit();

} catch (PDOException $e) {
    die("Error deleting book: " . $e->getMessage());
}
?>
