<?php
$host = 'localhost';
$dbname = 'clinic_db';
$username = 'root';
$password = '';

$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Get all appointments
$stmt = $pdo->query("SELECT * FROM appointments ORDER BY appointment_date DESC, appointment_time DESC");
$appointments = $stmt->fetchAll();

// Get doctors and patients for dropdown
$doctors = $pdo->query("SELECT name FROM doctors")->fetchAll();
$patients = $pdo->query("SELECT name FROM patients")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments | ClinicCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: #f4f6f9;
        }
        .sidebar {
            width: 260px;
            background: #0f172a;
            color: white;
            position: fixed;
            height: 100%;
            padding-top: 20px;
        }
        .sidebar-brand {
            padding: 20px;
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            border-bottom: 1px solid #1e293b;
        }
        .sidebar-nav a {
            display: block;
            padding: 14px 20px;
            color: #cbd5e1;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: #1e293b;
            color: white;
        }
        .sidebar-nav i {
            margin-right: 12px;
            width: 20px;
        }
        .main-content {
            margin-left: 260px;
            padding: 20px;
        }
        .card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }
        .btn-primary {
            background: #0d9488;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-primary:hover {
            background: #0f766e;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background: #f8fafc;
            font-weight: 600;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        .status-pending { background: #fed7aa; color: #b45309; }
        .status-confirmed { background: #dcfce7; color: #15803d; }
        .status-completed { background: #e0f2fe; color: #0369a1; }
        .status-cancelled { background: #fee2e2; color: #dc2626; }
        select {
            padding: 6px 10px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 16px;
            width: 90%;
            max-width: 450px;
        }
        .modal-content h3 {
            margin-bottom: 20px;
        }
        .modal-content input, .modal-content select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }
        .btn-save {
            background: #0d9488;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn-cancel {
            background: #e2e8f0;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-left: 10px;
        }
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #0d9488;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            z-index: 1100;
        }
        .toast.error {
            background: #dc2626;
        }
        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .user-avatar img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
        }
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand">🏥 ClinicCare</div>
    <nav class="sidebar-nav">
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="doctors.php"><i class="fas fa-user-md"></i> Doctors</a>
        <a href="patients.php"><i class="fas fa-users"></i> Patients</a>
        <a href="appointments.php" class="active"><i class="fas fa-calendar-check"></i> Appointments</a>
        <a href="prescriptions.php"><i class="fas fa-prescription-bottle"></i> Prescriptions</a>
        <a href="support.php"><i class="fas fa-headset"></i> Support</a>
        <a href="login.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</div>

<div class="main-content">
    <div class="top-header">
        <h1>📅 Appointments</h1>
        <div class="user-avatar">
            <img src="https://ui-avatars.com/api/?background=0D9488&color=fff&name=Admin" alt="admin">
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>All Appointments</h3>
            <button class="btn-primary" onclick="openModal()">+ New Appointment</button>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($appointments) > 0): ?>
                        <?php foreach($appointments as $app): ?>
                        <tr id="row_<?= $app['id'] ?>">
                            <td><?= $app['id'] ?></td>
                            <td><?= htmlspecialchars($app['patient_name']) ?></td>
                            <td><?= htmlspecialchars($app['doctor_name']) ?></td>
                            <td><?= $app['appointment_date'] ?></td>
                            <td><?= $app['appointment_time'] ?></td>
                            <td><span class="status-badge status-<?= $app['status'] ?>"><?= $app['status'] ?></span></td>
                            <td>
                                <select onchange="updateStatus(<?= $app['id'] ?>, this.value)">
                                    <option value="pending" <?= $app['status']=='pending'?'selected':'' ?>>Pending</option>
                                    <option value="confirmed" <?= $app['status']=='confirmed'?'selected':'' ?>>Confirmed</option>
                                    <option value="completed" <?= $app['status']=='completed'?'selected':'' ?>>Completed</option>
                                    <option value="cancelled" <?= $app['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                                </select>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align:center;">No appointments found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <h3>Book New Appointment</h3>
        <form id="appointmentForm">
            <input type="text" id="patient_name" placeholder="Patient Name" required>
            <input type="text" id="doctor_name" placeholder="Doctor Name" required>
            <input type="date" id="appointment_date" required>
            <input type="time" id="appointment_time" required>
            <button type="submit" class="btn-save">Save Appointment</button>
            <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('addModal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('addModal').style.display = 'none';
}

document.getElementById('appointmentForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    let formData = new URLSearchParams();
    formData.append('patient_name', document.getElementById('patient_name').value);
    formData.append('doctor_name', document.getElementById('doctor_name').value);
    formData.append('appointment_date', document.getElementById('appointment_date').value);
    formData.append('appointment_time', document.getElementById('appointment_time').value);
    
    try {
        let res = await fetch('backend/book_appointment.php', {
            method: 'POST',
            body: formData
        });
        let data = await res.json();
        
        if(data.success) {
            showToast('✅ ' + data.message);
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('❌ ' + data.message, 'error');
        }
    } catch(err) {
        showToast('❌ Error: ' + err.message, 'error');
    }
});

async function updateStatus(id, status) {
    let formData = new URLSearchParams();
    formData.append('id', id);
    formData.append('status', status);
    
    let res = await fetch('backend/update_status.php', {
        method: 'POST',
        body: formData
    });
    let data = await res.json();
    if(data.success) {
        showToast('✅ Status updated');
        setTimeout(() => location.reload(), 500);
    }
}

function showToast(msg, type) {
    let toast = document.createElement('div');
    toast.className = 'toast ' + (type === 'error' ? 'error' : '');
    toast.innerHTML = msg;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2000);
}

window.onclick = function(e) {
    if(e.target === document.getElementById('addModal')) closeModal();
}
</script>
</body>
</html>