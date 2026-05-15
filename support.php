<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Center | ClinicCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Additional Support Page Styles */
        .support-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 24px;
            padding: 40px;
            margin-bottom: 30px;
            color: white;
            text-align: center;
        }
        .support-hero h2 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .support-hero p {
            opacity: 0.9;
            font-size: 1rem;
        }
        .support-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .support-stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }
        .support-stat-card:hover {
            transform: translateY(-5px);
        }
        .support-stat-card i {
            font-size: 2.5rem;
            color: #0d9488;
            margin-bottom: 15px;
        }
        .support-stat-card h3 {
            font-size: 1.8rem;
            color: #0f172a;
            margin-bottom: 5px;
        }
        .support-stat-card p {
            color: #64748b;
            font-size: 0.9rem;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        .contact-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }
        .contact-card:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-color: #0d9488;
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
        .contact-card h3 {
            color: #0f172a;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }
        .contact-card p {
            color: #475569;
            margin-bottom: 10px;
        }
        .contact-card .detail {
            font-weight: 600;
            color: #0d9488;
            font-size: 1.1rem;
        }
        .faq-section {
            background: white;
            border-radius: 24px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .faq-section h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #0f172a;
        }
        .faq-item {
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 0;
        }
        .faq-question {
            font-weight: 600;
            color: #0f172a;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .faq-question:hover {
            color: #0d9488;
        }
        .faq-answer {
            display: none;
            padding-top: 10px;
            color: #64748b;
            line-height: 1.6;
        }
        .faq-answer.active {
            display: block;
        }
        .emergency-banner {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            border-radius: 20px;
            padding: 30px;
            color: white;
            text-align: center;
        }
        .emergency-banner i {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        .emergency-banner h3 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        .emergency-banner .emergency-number {
            font-size: 2rem;
            font-weight: bold;
            letter-spacing: 2px;
            margin-top: 15px;
        }
        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        .social-links a {
            width: 45px;
            height: 45px;
            background: #e2e8f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0f172a;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .social-links a:hover {
            background: #0d9488;
            color: white;
            transform: translateY(-3px);
        }
        .feedback-form {
            background: white;
            border-radius: 24px;
            padding: 30px;
        }
        .feedback-form h3 {
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: 0.2s;
        }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus {
            outline: none;
            border-color: #0d9488;
        }
        .btn-submit {
            background: #0d9488;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-submit:hover {
            background: #0f766e;
            transform: translateY(-2px);
        }
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #0d9488;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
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
        @media (max-width: 768px) {
            .support-hero { padding: 25px; }
            .emergency-banner .emergency-number { font-size: 1.3rem; }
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
            <a href="patients.php" class="nav-item"><i class="fas fa-users"></i><span>Patients</span></a>
            <a href="appointments.php" class="nav-item"><i class="fas fa-calendar-check"></i><span>Appointments</span></a>
            <a href="prescriptions.php" class="nav-item"><i class="fas fa-prescription-bottle"></i><span>Prescriptions</span></a>
            <a href="support.php" class="nav-item active"><i class="fas fa-headset"></i><span>Support</span></a>
        </nav>
        <div class="sidebar-footer"><a href="login.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></div>
    </aside>
    <main class="main-content">
        <header class="top-header">
            <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
            <div class="header-title">
                <h1>Support Center</h1>
                <p>We're here to help you 24/7</p>
            </div>
            <div class="user-avatar"><img src="https://ui-avatars.com/api/?background=0D9488&color=fff&name=Admin" alt="avatar"></div>
        </header>

        <!-- Hero Section -->
        <div class="support-hero">
            <i class="fas fa-headset" style="font-size: 3rem; margin-bottom: 15px;"></i>
            <h2>How Can We Help You?</h2>
            <p>Our support team is available 24/7 to assist you with any questions or concerns</p>
        </div>

        <!-- Stats Section -->
        <div class="support-stats">
            <div class="support-stat-card">
                <i class="fas fa-clock"></i>
                <h3>24/7</h3>
                <p>Support Available</p>
            </div>
            <div class="support-stat-card">
                <i class="fas fa-smile"></i>
                <h3>98%</h3>
                <p>Patient Satisfaction</p>
            </div>
            <div class="support-stat-card">
                <i class="fas fa-tachometer-alt"></i>
                <h3>&lt; 5min</h3>
                <p>Average Response Time</p>
            </div>
            <div class="support-stat-card">
                <i class="fas fa-globe"></i>
                <h3>24+</h3>
                <p>Countries Served</p>
            </div>
        </div>

        <!-- Contact Cards -->
        <div class="contact-grid">
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h3>Phone Support</h3>
                <p>Call us for immediate assistance</p>
                <p class="detail"><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                <p class="detail"><i class="fas fa-fax"></i> +1 (555) 123-4568</p>
                <p style="font-size: 0.8rem; margin-top: 10px;">Mon-Sat: 9AM - 8PM</p>
            </div>
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>Email Support</h3>
                <p>Send us an email</p>
                <p class="detail"><i class="fas fa-envelope"></i> support@cliniccare.com</p>
                <p class="detail"><i class="fas fa-envelope"></i> info@cliniccare.com</p>
                <p style="font-size: 0.8rem; margin-top: 10px;">Response within 24 hours</p>
            </div>
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Visit Us</h3>
                <p>Come visit our clinic</p>
                <p class="detail">123 Healthcare Avenue</p>
                <p class="detail">Medical District, NY 10001</p>
                <p style="font-size: 0.8rem; margin-top: 10px;">Free parking available</p>
            </div>
        </div>

        <!-- Two Column Grid for FAQ and Feedback -->
        <div class="two-col-grid">
            <!-- FAQ Section -->
            <div class="faq-section">
                <h3><i class="fas fa-question-circle"></i> Frequently Asked Questions</h3>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>How do I book an appointment?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">You can book an appointment online through our Appointments page, call our support number, or visit the clinic directly. Online booking is available 24/7.</div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>What insurance plans do you accept?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">We accept Medicare, Blue Cross, UnitedHealth, Aetna, and most major insurance plans. Contact our billing department for verification.</div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>Can I get my prescription refilled online?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">Yes! You can request prescription refills through our Prescriptions page. Refill requests are processed within 24-48 hours.</div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>What are the clinic visiting hours?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">We are open Monday to Saturday, 9:00 AM to 8:00 PM. Sunday closed for regular appointments, but emergency services are available 24/7.</div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>How do I access my medical records?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">Medical records are available through your patient portal. Login to your account and click on "Medical Records". You can also request physical copies at the front desk.</div>
                </div>
            </div>

            <!-- Feedback Form -->
            <div class="feedback-form">
                <h3><i class="fas fa-comment-dots"></i> Send us Feedback</h3>
                <form id="feedbackForm">
                    <div class="form-group">
                        <input type="text" id="feedback_name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" id="feedback_email" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <select id="feedback_subject">
                            <option value="">Select Subject</option>
                            <option value="general">General Inquiry</option>
                            <option value="appointment">Appointment Issue</option>
                            <option value="billing">Billing Question</option>
                            <option value="complaint">Complaint</option>
                            <option value="suggestion">Suggestion</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <textarea id="feedback_message" rows="4" placeholder="Your Message..." required></textarea>
                    </div>
                    <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Send Message</button>
                </form>
            </div>
        </div>

        <!-- Emergency Banner -->
        <div class="emergency-banner">
            <i class="fas fa-ambulance"></i>
            <h3>🚨 Medical Emergency?</h3>
            <p>For life-threatening emergencies, please call immediately</p>
            <div class="emergency-number">
                <i class="fas fa-phone"></i> 911
            </div>
            <p style="margin-top: 15px;">Or call our 24/7 Emergency Helpline:</p>
            <div class="emergency-number" style="font-size: 1.5rem;">
                +1 (555) 123-4567
            </div>
        </div>

        <!-- Social Links -->
        <div class="card" style="text-align: center;">
            <div class="card-header">
                <h3><i class="fas fa-share-alt"></i> Connect With Us</h3>
            </div>
            <div class="card-body">
                <p style="margin-bottom: 20px;">Follow us on social media for health tips and updates</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="js/main.js"></script>
<script>
// Toggle FAQ answers
function toggleFAQ(element) {
    const answer = element.nextElementSibling;
    answer.classList.toggle('active');
    const icon = element.querySelector('i');
    if(answer.classList.contains('active')) {
        icon.style.transform = 'rotate(180deg)';
    } else {
        icon.style.transform = 'rotate(0deg)';
    }
}

// Feedback Form Submission
document.getElementById('feedbackForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const name = document.getElementById('feedback_name').value;
    const email = document.getElementById('feedback_email').value;
    const subject = document.getElementById('feedback_subject').value;
    const message = document.getElementById('feedback_message').value;
    
    if(!name || !email || !message) {
        showToast('❌ Please fill all required fields', 'error');
        return;
    }
    
    // Show success message (demo)
    showToast('✅ Thank you! Your feedback has been sent. We\'ll get back to you soon.', 'success');
    this.reset();
});

function showToast(message, type) {
    const toast = document.createElement('div');
    toast.className = `toast ${type === 'error' ? 'error' : ''}`;
    toast.innerHTML = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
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