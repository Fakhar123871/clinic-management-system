<?php
require_once 'includes/config.php';
requireLogin();

// Get all patients from database
$stmt = $pdo->query("SELECT * FROM patients ORDER BY id DESC");
$patients = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients | ClinicCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            border-radius: 24px;
            padding: 30px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-content h3 {
            margin-bottom: 20px;
            color: #0f172a;
        }
        .modal-content input, .modal-content select, .modal-content textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
        }
        .modal-content button {
            padding: 12px 20px;
            margin-top: 10px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
        }
        .btn-save {
            background: #0d9488;
            color: white;
        }
        .btn-cancel {
            background: #e2e8f0;
            color: #334155;
            margin-left: 10px;
        }
        .delete-btn {
            background: #dc2626;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            border: none;
            cursor: pointer;
            font-size: 12px;
        }
        .edit-btn {
            background: #0d9488;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            border: none;
            cursor: pointer;
            font-size: 12px;
            margin-right: 5px;
        }
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #0d9488;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            z-index: 2100;
            animation: slideIn 0.3s ease;
        }
        .toast.error {
            background: #dc2626;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>
<div class="app-wrapper">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand"><i class="fas fa-hospital-user"></i><span>ClinicCare</span></div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="doctors.php" class="nav-item"><i class="fas fa-user-md"></i><span>Doctors</span></a>
            <a href="patients.php" class="nav-item active"><i class="fas fa-users"></i><span>Patients</span></a>
            <a href="appointments.php" class="nav-item"><i class="fas fa-calendar-check"></i><span>Appointments</span></a>
            <a href="prescriptions.php" class="nav-item"><i class="fas fa-prescription-bottle"></i><span>Prescriptions</span></a>
            <a href="support.php" class="nav-item"><i class="fas fa-headset"></i><span>Support</span></a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </aside>
    <main class="main-content">
        <header class="top-header">
            <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
            <div class="header-title">
                <h1>Patient Records</h1>
                <p>Manage patient information</p>
            </div>
            <div class="user-avatar">
                <img src="https://ui-avatars.com/api/?background=0D9488&color=fff&name=Admin" alt="avatar">
            </div>
        </header>
        
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-users"></i> Registered Patients</h3>
                <button class="btn-primary" onclick="openAddModal()" style="padding: 8px 20px; cursor: pointer;">
                    <i class="fas fa-user-plus"></i> Add Patient
                </button>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="patientsTableBody">
                        <?php foreach($patients as $patient): ?>
                        <tr id="row_<?php echo $patient['id']; ?>">
                            <td><?php echo $patient['id']; ?></td>
                            <td><?php echo htmlspecialchars($patient['name']); ?></td>
                            <td><?php echo $patient['age']; ?></td>
                            <td><?php echo $patient['gender']; ?></td>
                            <td><?php echo htmlspecialchars($patient['phone']); ?></td>
                            <td><?php echo htmlspecialchars($patient['email']); ?></td>
                            <td>
                                <button class="edit-btn" onclick="editPatient(<?php echo $patient['id']; ?>)">Edit</button>
                                <button class="delete-btn" onclick="deletePatient(<?php echo $patient['id']; ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(count($patients) == 0): ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No patients found. Click "Add Patient" to add.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Add Patient Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <h3><i class="fas fa-user-plus"></i> Add New Patient</h3>
        <form id="addPatientForm">
            <input type="text" id="add_name" placeholder="Full Name *" required>
            <input type="number" id="add_age" placeholder="Age *" required>
            <select id="add_gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
            <input type="tel" id="add_phone" placeholder="Phone Number">
            <input type="email" id="add_email" placeholder="Email Address">
            <textarea id="add_address" placeholder="Address" rows="2"></textarea>
            <div style="margin-top: 20px;">
                <button type="submit" class="btn-save">Save Patient</button>
                <button type="button" class="btn-cancel" onclick="closeAddModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Patient Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <h3><i class="fas fa-user-edit"></i> Edit Patient</h3>
        <form id="editPatientForm">
            <input type="hidden" id="edit_id">
            <input type="text" id="edit_name" placeholder="Full Name *" required>
            <input type="number" id="edit_age" placeholder="Age *" required>
            <select id="edit_gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
            <input type="tel" id="edit_phone" placeholder="Phone Number">
            <input type="email" id="edit_email" placeholder="Email Address">
            <textarea id="edit_address" placeholder="Address" rows="2"></textarea>
            <div style="margin-top: 20px;">
                <button type="submit" class="btn-save">Update Patient</button>
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script src="js/main.js"></script>
<script>
// Add Patient Function - REAL DATABASE INSERT
document.getElementById('addPatientForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new URLSearchParams();
    formData.append('name', document.getElementById('add_name').value);
    formData.append('age', document.getElementById('add_age').value);
    formData.append('gender', document.getElementById('add_gender').value);
    formData.append('phone', document.getElementById('add_phone').value);
    formData.append('email', document.getElementById('add_email').value);
    formData.append('address', document.getElementById('add_address').value);
    
    try {
        const response = await fetch('backend/add_patient.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: formData.toString()
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('✅ Patient added successfully!', 'success');
            closeAddModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('❌ Error: ' + result.message, 'error');
        }
    } catch (error) {
        showToast('❌ Error: ' + error.message, 'error');
    }
});

// Edit Patient Function
async function editPatient(id) {
    const response = await fetch(`backend/get_data.php?type=patients&id=${id}`);
    const result = await response.json();
    
    if (result.success && result.data) {
        document.getElementById('edit_id').value = result.data.id;
        document.getElementById('edit_name').value = result.data.name;
        document.getElementById('edit_age').value = result.data.age;
        document.getElementById('edit_gender').value = result.data.gender;
        document.getElementById('edit_phone').value = result.data.phone || '';
        document.getElementById('edit_email').value = result.data.email || '';
        document.getElementById('edit_address').value = result.data.address || '';
        
        document.getElementById('editModal').style.display = 'flex';
    }
}

// Update Patient
document.getElementById('editPatientForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new URLSearchParams();
    formData.append('id', document.getElementById('edit_id').value);
    formData.append('name', document.getElementById('edit_name').value);
    formData.append('age', document.getElementById('edit_age').value);
    formData.append('gender', document.getElementById('edit_gender').value);
    formData.append('phone', document.getElementById('edit_phone').value);
    formData.append('email', document.getElementById('edit_email').value);
    formData.append('address', document.getElementById('edit_address').value);
    
    const response = await fetch('backend/edit_patient.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: formData.toString()
    });
    
    const result = await response.json();
    
    if (result.success) {
        showToast('✅ Patient updated successfully!', 'success');
        closeEditModal();
        setTimeout(() => location.reload(), 1000);
    } else {
        showToast('❌ Error: ' + result.message, 'error');
    }
});

// Delete Patient
async function deletePatient(id) {
    if (confirm('Are you sure you want to delete this patient?')) {
        const formData = new URLSearchParams();
        formData.append('id', id);
        
        const response = await fetch('backend/delete_patient.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: formData.toString()
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('✅ Patient deleted successfully!', 'success');
            document.getElementById(`row_${id}`).remove();
        } else {
            showToast('❌ Error: ' + result.message, 'error');
        }
    }
}

function openAddModal() {
    document.getElementById('addModal').style.display = 'flex';
    document.getElementById('addPatientForm').reset();
}

function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

function showToast(message, type) {
    const toast = document.createElement('div');
    toast.className = `toast ${type === 'error' ? 'error' : ''}`;
    toast.innerHTML = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}

// Close modals when clicking outside
window.onclick = function(event) {
    if (event.target === document.getElementById('addModal')) {
        closeAddModal();
    }
    if (event.target === document.getElementById('editModal')) {
        closeEditModal();
    }
}
</script>
</body>
</html>