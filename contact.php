<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | ClinicCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .contact-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        .contact-info-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .contact-icon {
            width: 70px;
            height: 70px;
            background: #e6f7f5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .contact-icon i {
            font-size: 2rem;
            color: #0d9488;
        }
        .contact-form-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
        }
        .btn-submit {
            background: #0d9488;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
        }
        .map-container {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-top: 20px;
        }
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #0d9488;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            z-index: 9999;
        }
    </style>
</head>
<body>
<div class="app-wrapper">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand"><i class="fas fa-hospital-user"></i><span>ClinicCare</span></div>
        <nav class="sidebar-nav">
            <a href="index.html" class="nav-item"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="doctors.php" class="nav-item"><i class="fas fa-user-md"></i><span>Doctors</span></a>
            <a href="patients.php" class="nav-item"><i class="fas fa-users"></i><span>Patients</span></a>
            <a href="appointments.php" class="nav-item"><i class="fas fa-calendar-check"></i><span>Appointments</span></a>
            <a href="prescriptions.php" class="nav-item"><i class="fas fa-prescription-bottle"></i><span>Prescriptions</span></a>
            <a href="support.php" class="nav-item"><i class="fas fa-headset"></i><span>Support</span></a>
            <a href="contact.php" class="nav-item active"><i class="fas fa-envelope"></i><span>Contact</span></a>
        </nav>
        <div class="sidebar-footer"><a href="login.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></div>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
            <div class="header-title"><h1>Contact Us</h1><p>Get in touch with us</p></div>
            <div class="user-avatar"><img src="https://ui-avatars.com/api/?background=0D9488&color=fff&name=Admin" alt="avatar"></div>
        </header>

        <div class="contact-container">
            <!-- Contact Info Cards -->
            <div class="contact-info-card">
                <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
                <h3>Phone Number</h3>
                <p>+1 (555) 123-4567</p>
                <p>+1 (555) 123-4568 (Emergency)</p>
            </div>
            <div class="contact-info-card">
                <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                <h3>Email Address</h3>
                <p>support@cliniccare.com</p>
                <p>info@cliniccare.com</p>
            </div>
            <div class="contact-info-card">
                <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                <h3>Our Location</h3>
                <p>123 Healthcare Avenue</p>
                <p>Medical District, NY 10001</p>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-form-card">
            <h3>Send us a Message</h3>
            <form id="contactForm">
                <div class="form-group">
                    <input type="text" id="name" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="email" id="email" placeholder="Your Email" required>
                </div>
                <div class="form-group">
                    <select id="subject">
                        <option value="">Select Subject</option>
                        <option value="appointment">Appointment Inquiry</option>
                        <option value="billing">Billing Question</option>
                        <option value="feedback">Feedback</option>
                        <option value="complaint">Complaint</option>
                    </select>
                </div>
                <div class="form-group">
                    <textarea id="message" rows="5" placeholder="Your Message" required></textarea>
                </div>
                <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Send Message</button>
            </form>
        </div>

        <!-- Google Maps -->
        <div class="map-container">
            <h3>📍 Find Us Here</h3>
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.1!2d-73.987!3d40.748!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a9b311b2e9%3A0xd3c2d5b9f5c8e1a!2sNew%20York%2C%20NY!5e0!3m2!1sen!2sus!4v1!5m2!1sen!2sus" 
                width="100%" 
                height="300" 
                style="border:0; border-radius: 15px;" 
                allowfullscreen>
            </iframe>
        </div>
    </main>
</div>

// Contact Form Submission - REAL DATABASE INSERT
document.getElementById('contactForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    
    const formData = new URLSearchParams();
    formData.append('name', document.getElementById('name').value);
    formData.append('email', document.getElementById('email').value);
    formData.append('subject', document.getElementById('subject').value);
    formData.append('message', document.getElementById('message').value);
    
    try {
        const response = await fetch('backend/save_contact.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: formData.toString()
        });
        
        const result = await response.json();
        
        if(result.success) {
            showToast(result.message, 'success');
            document.getElementById('contactForm').reset();
        } else {
            showToast('❌ ' + result.message, 'error');
        }
    } catch(error) {
        showToast('❌ Error: ' + error.message, 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
    }
});

function showToast(message, type) {
    const toast = document.createElement('div');
    toast.className = `toast ${type === 'error' ? 'error' : ''}`;
    toast.innerHTML = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
}
</body>
</html>