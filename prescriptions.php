<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=clinic_db;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed");
}

// Get all prescriptions
$stmt = $pdo->query("SELECT * FROM prescriptions ORDER BY prescription_date DESC, id DESC");
$prescriptions = $stmt->fetchAll();

// Get patients and doctors for dropdown
$patients = $pdo->query("SELECT name FROM patients")->fetchAll();
$doctors = $pdo->query("SELECT name FROM doctors")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescriptions | ClinicCare</title>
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
        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .user-avatar img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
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
        .btn-danger {
            background: #dc2626;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }
        .btn-danger:hover {
            background: #b91c1c;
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
        .status-active { background: #dcfce7; color: #15803d; }
        .status-expired { background: #fee2e2; color: #dc2626; }
        .status-completed { background: #e0f2fe; color: #0369a1; }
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
            max-width: 550px;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-content h3 {
            margin-bottom: 20px;
            color: #0f172a;
        }
        .modal-content input, .modal-content select, .modal-content textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }
        .modal-content textarea {
            resize: vertical;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .btn-save {
            background: #0d9488;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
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
        .table-responsive {
            overflow-x: auto;
        }
        .view-details {
            background: #0d9488;
            color: white;
            padding: 4px 10px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            margin-right: 5px;
        }
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; }
            .form-row { grid-template-columns: 1fr; }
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
        <a href="appointments.php"><i class="fas fa-calendar-check"></i> Appointments</a>
        <a href="prescriptions.php" class="active"><i class="fas fa-prescription-bottle"></i> Prescriptions</a>
        <a href="support.php"><i class="fas fa-headset"></i> Support</a>
        <a href="login.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</div>

<div class="main-content">
    <div class="top-header">
        <h1>💊 Prescriptions</h1>
        <div class="user-avatar">
            <img src="https://ui-avatars.com/api/?background=0D9488&color=fff&name=Admin" alt="admin">
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-prescription-bottle"></i> All Prescriptions</h3>
            <button class="btn-primary" onclick="openAddModal()"><i class="fas fa-plus"></i> New Prescription</button>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th><th>Patient</th><th>Doctor</th><th>Medicine</th><th>Dosage</th><th>Date</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($prescriptions) > 0): ?>
                        <?php foreach($prescriptions as $pres): ?>
                        <tr id="row_<?= $pres['id'] ?>">
                            <td><?= $pres['id'] ?></td>
                            <td><?= htmlspecialchars($pres['patient_name']) ?></td>
                            <td><?= htmlspecialchars($pres['doctor_name']) ?></td>
                            <td><?= htmlspecialchars($pres['medicine_name']) ?></td>
                            <td><?= htmlspecialchars($pres['dosage']) ?></td>
                            <td><?= $pres['prescription_date'] ?></td>
                            <td><span class="status-badge status-<?= $pres['status'] ?>"><?= $pres['status'] ?></span></td>
                            <td>
                                <button class="view-details" onclick="viewPrescription(<?= $pres['id'] ?>)"><i class="fas fa-eye"></i> View</button>
                                <button class="btn-danger" onclick="deletePrescription(<?= $pres['id'] ?>)"><i class="fas fa-trash"></i> Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" style="text-align:center;">No prescriptions found. Click "New Prescription" to add.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Prescription Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <h3><i class="fas fa-plus-circle"></i> New Prescription</h3>
        <form id="prescriptionForm">
            <div class="form-row">
                <input type="text" id="patient_name" placeholder="Patient Name *" required>
                <input type="text" id="doctor_name" placeholder="Doctor Name *" required>
            </div>
            <div class="form-row">
                <input type="text" id="medicine_name" placeholder="Medicine Name *" required>
                <input type="text" id="dosage" placeholder="Dosage (e.g., 500mg) *" required>
            </div>
            <div class="form-row">
                <input type="text" id="frequency" placeholder="Frequency (e.g., 2 times/day)">
                <input type="text" id="duration" placeholder="Duration (e.g., 5 days)">
            </div>
            <input type="date" id="prescription_date" required>
            <textarea id="instructions" rows="3" placeholder="Instructions / Notes"></textarea>
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Save Prescription</button>
            <button type="button" class="btn-cancel" onclick="closeAddModal()"><i class="fas fa-times"></i> Cancel</button>
        </form>
    </div>
</div>

<!-- View Prescription Modal -->
<div id="viewModal" class="modal">
    <div class="modal-content" id="viewContent">
        <h3><i class="fas fa-prescription"></i> Prescription Details</h3>
        <div id="prescriptionDetails"></div>
        <button class="btn-cancel" onclick="closeViewModal()">Close</button>
    </div>
</div>

<script>
// Open Add Modal
function openAddModal() {
    document.getElementById('addModal').style.display = 'flex';
    document.getElementById('prescriptionForm').reset();
}

function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
}

function closeViewModal() {
    document.getElementById('viewModal').style.display = 'none';
}

// Add Prescription
document.getElementById('prescriptionForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new URLSearchParams();
    formData.append('patient_name', document.getElementById('patient_name').value);
    formData.append('doctor_name', document.getElementById('doctor_name').value);
    formData.append('medicine_name', document.getElementById('medicine_name').value);
    formData.append('dosage', document.getElementById('dosage').value);
    formData.append('frequency', document.getElementById('frequency').value);
    formData.append('duration', document.getElementById('duration').value);
    formData.append('instructions', document.getElementById('instructions').value);
    formData.append('prescription_date', document.getElementById('prescription_date').value);
    
    try {
        const response = await fetch('backend/add_prescription.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: formData.toString()
        });
        
        const result = await response.json();
        
        if(result.success) {
            showToast('✅ ' + result.message, 'success');
            closeAddModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('❌ ' + result.message, 'error');
        }
    } catch(error) {
        showToast('❌ Error: ' + error.message, 'error');
    }
});

// View Prescription
async function viewPrescription(id) {
    try {
        const response = await fetch(`backend/get_prescription.php?id=${id}`);
        const result = await response.json();
        
        if(result.success) {
            const p = result.data;
            document.getElementById('prescriptionDetails').innerHTML = `
                <div style="line-height: 1.8;">
                    <p><strong>📋 Prescription ID:</strong> ${p.id}</p>
                    <p><strong>👤 Patient Name:</strong> ${p.patient_name}</p>
                    <p><strong>👨‍⚕️ Doctor Name:</strong> ${p.doctor_name}</p>
                    <p><strong>💊 Medicine:</strong> ${p.medicine_name}</p>
                    <p><strong>💉 Dosage:</strong> ${p.dosage}</p>
                    <p><strong>⏰ Frequency:</strong> ${p.frequency || 'N/A'}</p>
                    <p><strong>📅 Duration:</strong> ${p.duration || 'N/A'}</p>
                    <p><strong>📆 Prescription Date:</strong> ${p.prescription_date}</p>
                    <p><strong>📝 Instructions:</strong> ${p.instructions || 'No instructions'}</p>
                    <p><strong>📊 Status:</strong> <span class="status-badge status-${p.status}">${p.status}</span></p>
                </div>
            `;
            document.getElementById('viewModal').style.display = 'flex';
        } else {
            showToast('❌ Failed to load prescription', 'error');
        }
    } catch(error) {
        showToast('❌ Error: ' + error.message, 'error');
    }
}

// Delete Prescription
async function deletePrescription(id) {
    if(confirm('Are you sure you want to delete this prescription?')) {
        const formData = new URLSearchParams();
        formData.append('id', id);
        
        const response = await fetch('backend/delete_prescription.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: formData.toString()
        });
        
        const result = await response.json();
        
        if(result.success) {
            showToast('✅ Prescription deleted', 'success');
            document.getElementById(`row_${id}`).remove();
        } else {
            showToast('❌ ' + result.message, 'error');
        }
    }
}

function showToast(message, type) {
    const toast = document.createElement('div');
    toast.className = `toast ${type === 'error' ? 'error' : ''}`;
    toast.innerHTML = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// Close modals on outside click
window.onclick = function(event) {
    if(event.target === document.getElementById('addModal')) closeAddModal();
    if(event.target === document.getElementById('viewModal')) closeViewModal();
}
</script>
</body>
</html>