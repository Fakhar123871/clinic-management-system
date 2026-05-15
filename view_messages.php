<?php
require_once 'includes/config.php';
session_start();

// Check if admin is logged in
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header('Location: login.php');
    exit();
}

// Get all messages
$messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();

// Update status to read when viewed
if(isset($_GET['mark_read'])) {
    $id = $_GET['mark_read'];
    $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?")->execute([$id]);
    header('Location: view_messages.php');
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages | Admin</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .message-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 4px solid #0d9488;
        }
        .message-card.unread {
            background: #f0fdf4;
            border-left-color: #dc2626;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        .status-unread { background: #dc2626; color: white; }
        .status-read { background: #0d9488; color: white; }
    </style>
</head>
<body>
<div class="app-wrapper">
    <aside class="sidebar">
        <div class="sidebar-brand">ClinicCare Admin</div>
        <nav class="sidebar-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="view_messages.php" class="active">Contact Messages</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>
    <main class="main-content">
        <h1>📬 Contact Messages</h1>
        <p>Total messages: <?= count($messages) ?></p>
        
        <?php foreach($messages as $msg): ?>
        <div class="message-card <?= $msg['status'] == 'unread' ? 'unread' : '' ?>">
            <div class="message-header">
                <div>
                    <strong><i class="fas fa-user"></i> <?= htmlspecialchars($msg['name']) ?></strong>
                    <span style="margin-left: 15px;"><i class="fas fa-envelope"></i> <?= htmlspecialchars($msg['email']) ?></span>
                </div>
                <div>
                    <span class="status-badge status-<?= $msg['status'] ?>"><?= $msg['status'] ?></span>
                    <small style="margin-left: 10px;"><?= $msg['created_at'] ?></small>
                </div>
            </div>
            <div>
                <strong>Subject:</strong> <span style="background: #e2e8f0; padding: 2px 8px; border-radius: 20px;"><?= htmlspecialchars($msg['subject']) ?></span>
            </div>
            <div style="margin-top: 10px;">
                <strong>Message:</strong>
                <p style="margin-top: 5px; background: #f8fafc; padding: 10px; border-radius: 8px;"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
            </div>
            <?php if($msg['status'] == 'unread'): ?>
            <a href="?mark_read=<?= $msg['id'] ?>" class="btn-primary" style="display: inline-block; margin-top: 10px; padding: 5px 15px; font-size: 12px;">Mark as Read</a>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
        
        <?php if(count($messages) == 0): ?>
        <div class="card" style="text-align: center; padding: 40px;">
            <i class="fas fa-inbox" style="font-size: 3rem; color: #cbd5e1;"></i>
            <p>No messages yet</p>
        </div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>