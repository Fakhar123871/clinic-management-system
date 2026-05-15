<?php
require_once 'includes/config.php';

// Get all doctors from database
$stmt = $pdo->query("SELECT * FROM doctors ORDER BY id DESC");
$doctors = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors | ClinicCare</title>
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
            margin: 8px 0;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
        }
        .modal-content input:focus, .modal-content select:focus {
            outline: none;
            border-color: #0d9488;
        }
        .btn-save {
            background: #0d9488;
            color: white;
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 15px;
        }
        .btn-cancel {
            background: #e2e8f0;
            color: #334155;
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-left: 10px;
        }
        .delete-btn {
            background: #dc2626;
            color: white;
            padding: 4px 12px;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            font-size: 12px;
        }
        .edit-btn {
            background: #0d9488;
            color: white;
            padding: 4px 12px;
            border: none;
            border-radius: 15px;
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
            border-radius: 8px;
            z-index: 9999;
            animation: slideIn 0.3s ease;
        }
        .toast.error {
            background: #dc2626;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
    </style>
</head>
<body>
<div class="app-wrapper">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand"><i class="fas fa-hospital-user"></i><span>ClinicCare</span></div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="doctors.php" class="nav-item active"><i class="fas fa-user-md"></i><span>Doctors</span></a>
            <a href="patients.php" class="nav-item"><i class="fas fa-users"></i><span>Patients</span></a>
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
                <h1>Doctors Management</h1>
                <p>Manage doctor profiles and specialties</p>
            </div>
            <div class="user-avatar">
                <img src="https://ui-avatars.com/api/?background=0D9488&color=fff&name=Admin" alt="avatar">
            </div>
        </header>
        
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-user-md"></i> Our Doctors</h3>
                <button class="btn-primary" onclick="openAddModal()" style="padding: 8px 20px; cursor: pointer;">
                    <i class="fas fa-plus"></i> Add Doctor
                </button>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th><th>Name</th><th>Specialty</th><th>Phone</th><th>Email</th><th>Experience</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="doctorsTableBody">
                        <?php if(count($doctors) > 0): ?>
                            <?php foreach($doctors as $doctor): ?>
                            <tr id="row_<?php echo $doctor['id']; ?>">
                                <td><?php echo $doctor['id']; ?></td>
                                <td><?php echo htmlspecialchars($doctor['name']); ?></td>
                                <td><?php echo htmlspecialchars($doctor['specialty']); ?></td>
                                <td><?php echo htmlspecialchars($doctor['phone']); ?></td>
                                <td><?php echo htmlspecialchars($doctor['email']); ?></td>
                                <td><?php echo $doctor['experience'] ? $doctor['experience'] . ' yrs' : 'N/A'; ?></td>
                                <td>
                                    <button class="edit-btn" onclick="editDoctor(<?php echo $doctor['id']; ?>)"><i class="fas fa-edit"></i> Edit</button>
                                    <button class="delete-btn" onclick="deleteDoctor(<?php echo $doctor['id']; ?>)"><i class="fas fa-trash"></i> Delete</button>
                                 </td>
                             </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align:center;">No doctors found. Click "Add Doctor" to add.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Add Doctor Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <h3><i class="fas fa-user-md"></i> Add New Doctor</h3>
        <form id="addDoctorForm">
            <input type="text" id="add_name" placeholder="Full Name *" required>
            <input type="text" id="add_specialty" placeholder="Specialty *" required>
            <div class="form-row">
                <input type="text" id="add_phone" placeholder="Phone">
                <input type="email" id="add_email" placeholder="Email">
            </div>
            <div class="form-row">
                <input type="text" id="add_available_days" placeholder="Available Days (e.g., Mon, Wed, Fri)">
                <input type="number" id="add_experience" placeholder="Experience (years)">
            </div>
            <input type="text" id="add_qualification" placeholder="Qualification">
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Save Doctor</button>
            <button type="button" class="btn-cancel" onclick="closeAddModal()"><i class="fas fa-times"></i> Cancel</button>
        </form>
    </div>
</div>

<!-- Edit Doctor Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <h3><i class="fas fa-user-edit"></i> Edit Doctor</h3>
        <form id="editDoctorForm">
            <input type="hidden" id="edit_id">
            <input type="text" id="edit_name" placeholder="Full Name *" required>
            <input type="text" id="edit_specialty" placeholder="Specialty *" required>
            <div class="form-row">
                <input type="text" id="edit_phone" placeholder="Phone">
                <input type="email" id="edit_email" placeholder="Email">
            </div>
            <div class="form-row">
                <input type="text" id="edit_available_days" placeholder="Available Days">
                <input type="number" id="edit_experience" placeholder="Experience (years)">
            </div>
            <input type="text" id="edit_qualification" placeholder="Qualification">
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Update Doctor</button>
            <button type="button" class="btn-cancel" onclick="closeEditModal()"><i class="fas fa-times"></i> Cancel</button>
        </form>
    </div>
</div>

<script src="js/main.js"></script>
<script>
// ============ ADD DOCTOR ============
document.getElementById('addDoctorForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new URLSearchParams();
    formData.append('name', document.getElementById('add_name').value);
    formData.append('specialty', document.getElementById('add_specialty').value);
    formData.append('phone', document.getElementById('add_phone').value);
    formData.append('email', document.getElementById('add_email').value);
    formData.append('available_days', document.getElementById('add_available_days').value);
    formData.append('experience', document.getElementById('add_experience').value);
    formData.append('qualification', document.getElementById('add_qualification').value);
    
    try {
        const response = await fetch('backend/add_doctor.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: formData.toString()
        });
        
        const result = await response.json();
        
        if(result.success) {
            showToast('✅ Doctor added successfully!', 'success');
            closeAddModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('❌ Error: ' + result.message, 'error');
        }
    } catch(error) {
        showToast('❌ Error: ' + error.message, 'error');
    }
});

// ============ EDIT DOCTOR ============
async function editDoctor(id) {
    const response = await fetch(`backend/get_data.php?type=doctors&id=${id}`);
    const result = await response.json();
    
    if(result.success && result.data) {
        document.getElementById('edit_id').value = result.data.id;
        document.getElementById('edit_name').value = result.data.name;
        document.getElementById('edit_specialty').value = result.data.specialty;
        document.getElementById('edit_phone').value = result.data.phone || '';
        document.getElementById('edit_email').value = result.data.email || '';
        document.getElementById('edit_available_days').value = result.data.available_days || '';
        document.getElementById('edit_experience').value = result.data.experience || '';
        document.getElementById('edit_qualification').value = result.data.qualification || '';
        
        document.getElementById('editModal').style.display = 'flex';
    } else {
        showToast('❌ Failed to load doctor data', 'error');
    }
}

// ============ UPDATE DOCTOR ============
document.getElementById('editDoctorForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new URLSearchParams();
    formData.append('id', document.getElementById('edit_id').value);
    formData.append('name', document.getElementById('edit_name').value);
    formData.append('specialty', document.getElementById('edit_specialty').value);
    formData.append('phone', document.getElementById('edit_phone').value);
    formData.append('email', document.getElementById('edit_email').value);
    formData.append('available_days', document.getElementById('edit_available_days').value);
    formData.append('experience', document.getElementById('edit_experience').value);
    formData.append('qualification', document.getElementById('edit_qualification').value);
    
    try {
        const response = await fetch('backend/edit_doctor.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: formData.toString()
        });
        
        const result = await response.json();
        
        if(result.success) {
            showToast('✅ Doctor updated successfully!', 'success');
            closeEditModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('❌ Error: ' + result.message, 'error');
        }
    } catch(error) {
        showToast('❌ Error: ' + error.message, 'error');
    }
});

// ============ DELETE DOCTOR ============
async function deleteDoctor(id) {
    if(confirm('⚠️ Are you sure you want to delete this doctor? This action cannot be undone.')) {
        const formData = new URLSearchParams();
        formData.append('id', id);
        
        try {
            const response = await fetch('backend/delete_doctor.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: formData.toString()
            });
            
            const result = await response.json();
            
            if(result.success) {
                showToast('✅ Doctor deleted successfully!', 'success');
                document.getElementById(`row_${id}`).remove();
            } else {
                showToast('❌ Error: ' + result.message, 'error');
            }
        } catch(error) {
            showToast('❌ Error: ' + error.message, 'error');
        }
    }
}

// ============ MODAL FUNCTIONS ============
function openAddModal() {
    document.getElementById('addModal').style.display = 'flex';
    document.getElementById('addDoctorForm').reset();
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
    setTimeout(() => toast.remove(), 3000);
}

// Close modals when clicking outside
window.onclick = function(event) {
    if(event.target === document.getElementById('addModal')) {
        closeAddModal();
    }
    if(event.target === document.getElementById('editModal')) {
        closeEditModal();
    }
}

// Mobile sidebar toggle
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');
if(menuToggle && sidebar) {
    menuToggle.addEventListener('click', () => {
        if(window.innerWidth <= 992) {
            if(sidebar.style.transform === 'translateX(0px)') {
                sidebar.style.transform = 'translateX(-100%)';
            } else {
                sidebar.style.transform = 'translateX(0px)';
            }
        }
    });
}
</script>
</body>
</html>