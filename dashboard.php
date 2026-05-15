<?php include 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | ClinicCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="app-wrapper">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand"><i class="fas fa-hospital-user"></i><span>ClinicCare</span></div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item active"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="doctors.php" class="nav-item"><i class="fas fa-user-md"></i><span>Doctors</span></a>
            <a href="patients.php" class="nav-item"><i class="fas fa-users"></i><span>Patients</span></a>
            <a href="appointments.php" class="nav-item"><i class="fas fa-calendar-check"></i><span>Appointments</span></a>
            <a href="prescriptions.php" class="nav-item"><i class="fas fa-prescription-bottle"></i><span>Prescriptions</span></a>
            <a href="support.php" class="nav-item"><i class="fas fa-headset"></i><span>Support</span></a>
        </nav>
        <div class="sidebar-footer"><a href="login.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></div>
    </aside>
    <main class="main-content">
        <header class="top-header">
            <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
            <div class="header-title"><h1>Analytics Dashboard</h1><p>Welcome back, Admin</p></div>
            <div class="user-avatar"><img src="https://ui-avatars.com/api/?background=0D9488&color=fff&name=Admin" alt="avatar"></div>
        </header>
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-chart-line"></i></div><div class="stat-info"><h3>1,245</h3><p>Total Visits</p></div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-dollar-sign"></i></div><div class="stat-info"><h3>$28.4k</h3><p>Revenue</p></div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-prescription"></i></div><div class="stat-info"><h3>342</h3><p>Prescriptions</p></div></div>
        </div>
        <div class="card"><div class="card-header"><h3>Monthly Performance</h3></div><div class="card-body"><p>March 2025: +23% growth in appointments. Patient satisfaction 4.8/5</p><div class="progress-bar"><div style="width:92%; background:#0D9488; height:8px; border-radius:10px;"></div></div></div></div>
    </main>
</div>
<script src="js/main.js"></script>
</body>
</html>