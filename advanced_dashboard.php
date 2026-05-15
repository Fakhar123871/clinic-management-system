<?php
require_once 'includes/config.php';

// Get statistics from database
$totalDoctors = $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
$totalPatients = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$totalAppointments = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
$todayAppointments = $pdo->query("SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()")->fetchColumn();

// Get monthly data for chart
$monthlyData = $pdo->query("
    SELECT 
        DATE_FORMAT(appointment_date, '%M') as month,
        COUNT(*) as count,
        MONTH(appointment_date) as month_num
    FROM appointments 
    WHERE appointment_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY MONTH(appointment_date)
    ORDER BY month_num ASC
")->fetchAll();

$months = [];
$counts = [];
foreach($monthlyData as $data) {
    $months[] = $data['month'];
    $counts[] = $data['count'];
}

// Get recent appointments - DIRECT QUERY (no JOIN)
$recentAppointments = $pdo->query("
    SELECT id, patient_name, doctor_name, appointment_date, appointment_time, status
    FROM appointments 
    ORDER BY appointment_date DESC 
    LIMIT 5
")->fetchAll();

// Get top doctors - DIRECT QUERY
$topDoctors = $pdo->query("
    SELECT doctor_name as name, COUNT(*) as appointment_count
    FROM appointments 
    GROUP BY doctor_name
    ORDER BY appointment_count DESC
    LIMIT 5
")->fetchAll();

// Get status wise counts
$pendingCount = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'")->fetchColumn();
$confirmedCount = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'confirmed'")->fetchColumn();
$completedCount = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'completed'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Analytics | ClinicCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .stats-grid-advanced {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        .stat-card-advanced {
            background: white;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }
        .stat-card-advanced:hover {
            transform: translateY(-5px);
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #0d9488;
        }
        .stat-label {
            color: #64748b;
            margin-top: 5px;
        }
        .chart-container {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .two-col-grid-advanced {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        .info-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .info-card h3 {
            margin-bottom: 20px;
            color: #0f172a;
            border-bottom: 2px solid #0d9488;
            padding-bottom: 10px;
        }
        .info-card ul {
            list-style: none;
            padding: 0;
        }
        .info-card li {
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .badge {
            background: #0d9488;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            margin-left: 10px;
        }
        .status-badge {
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 11px;
            margin-left: 10px;
        }
        .status-pending { background: #fed7aa; color: #b45309; }
        .status-confirmed { background: #dcfce7; color: #15803d; }
        .status-completed { background: #e0f2fe; color: #0369a1; }
        .status-cancelled { background: #fee2e2; color: #dc2626; }
        @media (max-width: 768px) {
            .two-col-grid-advanced { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="app-wrapper">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand"><i class="fas fa-hospital-user"></i><span>ClinicCare</span></div>
        <nav class="sidebar-nav">
            <a href="index.html" class="nav-item"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="advanced_dashboard.php" class="nav-item active"><i class="fas fa-chart-line"></i><span>Advanced Analytics</span></a>
            <a href="doctors.php" class="nav-item"><i class="fas fa-user-md"></i><span>Doctors</span></a>
            <a href="patients.php" class="nav-item"><i class="fas fa-users"></i><span>Patients</span></a>
            <a href="appointments.php" class="nav-item"><i class="fas fa-calendar-check"></i><span>Appointments</span></a>
            <a href="prescriptions.php" class="nav-item"><i class="fas fa-prescription-bottle"></i><span>Prescriptions</span></a>
            <a href="support.php" class="nav-item"><i class="fas fa-headset"></i><span>Support</span></a>
            <a href="symptom_checker.php" class="nav-item"><i class="fas fa-robot"></i><span>AI Symptom Checker</span></a>
        </nav>
        <div class="sidebar-footer"><a href="login.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></div>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
            <div class="header-title">
                <h1>📊 Advanced Analytics Dashboard</h1>
                <p>Real-time clinic insights and reports</p>
            </div>
            <div class="user-avatar"><img src="https://ui-avatars.com/api/?background=0D9488&color=fff&name=Admin" alt="avatar"></div>
        </header>

        <!-- Stats Cards -->
        <div class="stats-grid-advanced">
            <div class="stat-card-advanced">
                <div class="stat-number"><?= $totalDoctors ?></div>
                <div class="stat-label"><i class="fas fa-user-md"></i> Total Doctors</div>
            </div>
            <div class="stat-card-advanced">
                <div class="stat-number"><?= $totalPatients ?></div>
                <div class="stat-label"><i class="fas fa-users"></i> Total Patients</div>
            </div>
            <div class="stat-card-advanced">
                <div class="stat-number"><?= $totalAppointments ?></div>
                <div class="stat-label"><i class="fas fa-calendar"></i> Total Appointments</div>
            </div>
            <div class="stat-card-advanced">
                <div class="stat-number"><?= $todayAppointments ?></div>
                <div class="stat-label"><i class="fas fa-clock"></i> Today's Appointments</div>
            </div>
        </div>

        <!-- Appointment Status Chart -->
        <div class="chart-container">
            <h3><i class="fas fa-chart-pie"></i> Appointment Status Distribution</h3>
            <canvas id="statusChart" height="100"></canvas>
        </div>

        <!-- Chart -->
        <div class="chart-container">
            <h3><i class="fas fa-chart-line"></i> Appointment Trends (Last 6 Months)</h3>
            <canvas id="appointmentChart" height="100"></canvas>
        </div>

        <!-- Two Column Grid -->
        <div class="two-col-grid-advanced">
            <!-- Recent Appointments -->
            <div class="info-card">
                <h3><i class="fas fa-clock"></i> Recent Appointments</h3>
                <ul>
                    <?php if(count($recentAppointments) > 0): ?>
                        <?php foreach($recentAppointments as $app): ?>
                        <li>
                            <strong><?= htmlspecialchars($app['patient_name'] ?? 'N/A') ?></strong><br>
                            <small>Dr. <?= htmlspecialchars($app['doctor_name'] ?? 'N/A') ?></small>
                            <span class="badge"><?= $app['appointment_date'] ?></span>
                            <span class="status-badge status-<?= $app['status'] ?>"><?= $app['status'] ?></span>
                        </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>No appointments found</li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Top Doctors -->
            <div class="info-card">
                <h3><i class="fas fa-trophy"></i> Top Performing Doctors</h3>
                <ul>
                    <?php if(count($topDoctors) > 0): ?>
                        <?php foreach($topDoctors as $doc): ?>
                        <li>
                            <strong><?= htmlspecialchars($doc['name']) ?></strong><br>
                            <span class="badge"><?= $doc['appointment_count'] ?> appointments</span>
                        </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>No data available</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <!-- Performance Summary -->
        <div class="chart-container">
            <h3><i class="fas fa-chart-pie"></i> Performance Summary</h3>
            <div style="display: flex; justify-content: space-around; flex-wrap: wrap; gap: 20px;">
                <div style="text-align: center;">
                    <div class="stat-number"><?= $totalPatients > 0 ? round(($totalAppointments / $totalPatients) * 100) : 0 ?>%</div>
                    <div class="stat-label">Patient Engagement</div>
                </div>
                <div style="text-align: center;">
                    <div class="stat-number"><?= $totalDoctors > 0 ? round($totalAppointments / $totalDoctors) : 0 ?></div>
                    <div class="stat-label">Avg Appointments/Doctor</div>
                </div>
                <div style="text-align: center;">
                    <div class="stat-number"><?= $todayAppointments ?></div>
                    <div class="stat-label">Today's Load</div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
// Appointment Trends Chart
const ctx = document.getElementById('appointmentChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Number of Appointments',
            data: <?= json_encode($counts) ?>,
            borderColor: '#0d9488',
            backgroundColor: 'rgba(13,148,136,0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#0d9488',
            pointBorderColor: '#fff',
            pointRadius: 6,
            pointHoverRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { position: 'top' }
        },
        scales: {
            y: { beginAtZero: true, grid: { color: '#e2e8f0' } },
            x: { grid: { display: false } }
        }
    }
});

// Status Distribution Chart
const ctx2 = document.getElementById('statusChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Confirmed', 'Completed'],
        datasets: [{
            data: [<?= $pendingCount ?>, <?= $confirmedCount ?>, <?= $completedCount ?>],
            backgroundColor: ['#f59e0b', '#0d9488', '#3b82f6'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});

// Mobile sidebar toggle
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');
if(menuToggle && sidebar) {
    menuToggle.addEventListener('click', () => {
        if(window.innerWidth <= 992) {
            sidebar.style.transform = sidebar.style.transform === 'translateX(0px)' ? 'translateX(-100%)' : 'translateX(0px)';
        }
    });
}
</script>
</body>
</html>