<?php
require_once 'includes/config.php';

// Get all symptoms from database for suggestions
$allSymptoms = $pdo->query("SELECT DISTINCT symptom_list FROM symptoms")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Symptom Checker | ClinicCare</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .symptom-container {
            max-width: 700px;
            margin: 0 auto;
        }
        .symptom-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 15px;
            margin: 30px 0;
        }
        .symptom-card {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
        }
        .symptom-card:hover {
            border-color: #0d9488;
            transform: scale(1.02);
        }
        .symptom-card.selected {
            background: #e6f7f5;
            border-color: #0d9488;
            color: #0d9488;
        }
        .symptom-card i {
            font-size: 2rem;
            display: block;
            margin-bottom: 8px;
        }
        .result-box {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            border-radius: 20px;
            padding: 25px;
            margin-top: 30px;
            display: none;
        }
        .severity-high { background: #dc2626; color: white; }
        .severity-medium { background: #f59e0b; color: white; }
        .severity-low { background: #0d9488; color: white; }
        .btn-consult {
            background: #0d9488;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 15px;
        }
        .selected-symptoms {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 12px;
            margin: 20px 0;
        }
        .symptom-tag {
            background: #0d9488;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            display: inline-block;
            margin: 5px;
            font-size: 13px;
        }
        .remove-symptom {
            cursor: pointer;
            margin-left: 8px;
            font-size: 12px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .result-box.show {
            display: block;
            animation: fadeIn 0.5s ease;
        }
    </style>
</head>
<body>
<div class="app-wrapper">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand"><i class="fas fa-hospital-user"></i><span>ClinicCare</span></div>
        <nav class="sidebar-nav">
            <a href="index.html" class="nav-item"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="advanced_dashboard.php" class="nav-item"><i class="fas fa-chart-line"></i><span>Analytics</span></a>
            <a href="doctors.php" class="nav-item"><i class="fas fa-user-md"></i><span>Doctors</span></a>
            <a href="patients.php" class="nav-item"><i class="fas fa-users"></i><span>Patients</span></a>
            <a href="appointments.php" class="nav-item"><i class="fas fa-calendar-check"></i><span>Appointments</span></a>
            <a href="prescriptions.php" class="nav-item"><i class="fas fa-prescription-bottle"></i><span>Prescriptions</span></a>
            <a href="support.php" class="nav-item"><i class="fas fa-headset"></i><span>Support</span></a>
            <a href="symptom_checker.php" class="nav-item active"><i class="fas fa-robot"></i><span>AI Symptom Checker</span></a>
        </nav>
        <div class="sidebar-footer"><a href="login.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></div>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
            <div class="header-title">
                <h1>🤖 AI Symptom Checker</h1>
                <p>AI-powered health assessment tool</p>
            </div>
            <div class="user-avatar"><img src="https://ui-avatars.com/api/?background=0D9488&color=fff&name=Admin" alt="avatar"></div>
        </header>

        <div class="symptom-container">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-stethoscope"></i> Select Your Symptoms</h3>
                </div>
                <div class="card-body">
                    <p>Select the symptoms you're experiencing. Our AI will analyze and provide possible conditions.</p>
                    <p style="font-size: 12px; color: #dc2626; background: #fee2e2; padding: 8px; border-radius: 8px;">
                        <i class="fas fa-exclamation-triangle"></i> This is for informational purposes only. Always consult a doctor!
                    </p>

                    <!-- Selected Symptoms Display -->
                    <div id="selectedSymptomsDisplay" class="selected-symptoms" style="display: none;">
                        <strong><i class="fas fa-check-circle"></i> Selected Symptoms:</strong>
                        <div id="selectedSymptomsList"></div>
                    </div>

                    <!-- Symptoms Grid -->
                    <div class="symptom-grid">
                        <div class="symptom-card" data-symptom="fever">
                            <i class="fas fa-temperature-high"></i>
                            <span>Fever</span>
                        </div>
                        <div class="symptom-card" data-symptom="cough">
                            <i class="fas fa-lungs"></i>
                            <span>Cough</span>
                        </div>
                        <div class="symptom-card" data-symptom="headache">
                            <i class="fas fa-head-side"></i>
                            <span>Headache</span>
                        </div>
                        <div class="symptom-card" data-symptom="fatigue">
                            <i class="fas fa-bed"></i>
                            <span>Fatigue</span>
                        </div>
                        <div class="symptom-card" data-symptom="cold">
                            <i class="fas fa-thermometer-half"></i>
                            <span>Cold</span>
                        </div>
                        <div class="symptom-card" data-symptom="body_pain">
                            <i class="fas fa-dumbbell"></i>
                            <span>Body Pain</span>
                        </div>
                        <div class="symptom-card" data-symptom="sore_throat">
                            <i class="fas fa-comment-dots"></i>
                            <span>Sore Throat</span>
                        </div>
                        <div class="symptom-card" data-symptom="nausea">
                            <i class="fas fa-stomach"></i>
                            <span>Nausea</span>
                        </div>
                        <div class="symptom-card" data-symptom="chest_pain">
                            <i class="fas fa-heartbeat"></i>
                            <span>Chest Pain</span>
                        </div>
                        <div class="symptom-card" data-symptom="shortness_breath">
                            <i class="fas fa-wind"></i>
                            <span>Shortness of Breath</span>
                        </div>
                        <div class="symptom-card" data-symptom="vomiting">
                            <i class="fas fa-vomit"></i>
                            <span>Vomiting</span>
                        </div>
                        <div class="symptom-card" data-symptom="stomach_pain">
                            <i class="fas fa-belly"></i>
                            <span>Stomach Pain</span>
                        </div>
                    </div>

                    <button id="analyzeBtn" class="btn-primary" style="width: 100%; padding: 15px; margin-top: 20px;">
                        <i class="fas fa-robot"></i> Analyze Symptoms
                    </button>

                    <!-- Result Box -->
                    <div id="resultBox" class="result-box">
                        <div id="resultContent"></div>
                        <button class="btn-consult" onclick="location.href='appointments.php'">
                            <i class="fas fa-calendar-check"></i> Book Appointment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
// Selected symptoms array
let selectedSymptoms = [];

// Symptom click handler
document.querySelectorAll('.symptom-card').forEach(card => {
    card.addEventListener('click', function() {
        const symptom = this.dataset.symptom;
        const index = selectedSymptoms.indexOf(symptom);
        
        if(index === -1) {
            selectedSymptoms.push(symptom);
            this.classList.add('selected');
        } else {
            selectedSymptoms.splice(index, 1);
            this.classList.remove('selected');
        }
        
        updateSelectedDisplay();
    });
});

// Update selected symptoms display
function updateSelectedDisplay() {
    const displayDiv = document.getElementById('selectedSymptomsDisplay');
    const listDiv = document.getElementById('selectedSymptomsList');
    
    if(selectedSymptoms.length > 0) {
        displayDiv.style.display = 'block';
        listDiv.innerHTML = selectedSymptoms.map(symptom => 
            `<span class="symptom-tag">
                ${symptom.replace('_', ' ').toUpperCase()}
                <span class="remove-symptom" onclick="removeSymptom('${symptom}')">✕</span>
            </span>`
        ).join('');
    } else {
        displayDiv.style.display = 'none';
    }
}

// Remove symptom function
function removeSymptom(symptom) {
    selectedSymptoms = selectedSymptoms.filter(s => s !== symptom);
    document.querySelectorAll('.symptom-card').forEach(card => {
        if(card.dataset.symptom === symptom) {
            card.classList.remove('selected');
        }
    });
    updateSelectedDisplay();
}

// Analyze symptoms
document.getElementById('analyzeBtn').addEventListener('click', function() {
    if(selectedSymptoms.length === 0) {
        alert('Please select at least one symptom');
        return;
    }
    
    const resultBox = document.getElementById('resultBox');
    const resultContent = document.getElementById('resultContent');
    
    // Show loading
    resultContent.innerHTML = '<div style="text-align: center;"><i class="fas fa-spinner fa-spin"></i> AI is analyzing your symptoms...</div>';
    resultBox.classList.add('show');
    
    // AI Analysis Logic
    setTimeout(() => {
        const symptoms = selectedSymptoms;
        let prediction = "";
        let severity = "Low";
        let advice = "";
        let urgency = "";
        
        // Critical conditions first
        if(symptoms.includes('chest_pain') || symptoms.includes('shortness_breath')) {
            prediction = "⚠️ Cardiac or Respiratory Issue";
            severity = "High";
            advice = "⚠️ URGENT: Please consult a doctor immediately or visit the emergency room!";
            urgency = "emergency";
        }
        else if(symptoms.includes('fever') && symptoms.includes('cough') && symptoms.includes('shortness_breath')) {
            prediction = "🦠 Possible COVID-19";
            severity = "High";
            advice = "Isolate immediately, get tested for COVID-19, consult a doctor. Monitor oxygen levels.";
            urgency = "urgent";
        }
        else if(symptoms.includes('fever') && symptoms.includes('cough') && symptoms.includes('cold')) {
            prediction = "🤧 Common Cold or Seasonal Flu";
            severity = "Medium";
            advice = "Rest, stay hydrated, take over-the-counter medication. Consult doctor if fever persists more than 3 days.";
        }
        else if(symptoms.includes('fever') && symptoms.includes('body_pain') && symptoms.includes('fatigue')) {
            prediction = "🦠 Viral Fever";
            severity = "Medium";
            advice = "Take rest, drink plenty of fluids, take paracetamol for fever. Consult if fever > 102°F.";
        }
        else if(symptoms.includes('headache') && symptoms.includes('nausea') && symptoms.includes('sensitivity_to_light')) {
            prediction = "🤕 Migraine";
            severity = "Medium";
            advice = "Rest in a dark, quiet room. Avoid stress and bright lights. Consult neurologist if frequent.";
        }
        else if(symptoms.includes('nausea') && symptoms.includes('vomiting') && symptoms.includes('stomach_pain')) {
            prediction = "🤢 Food Poisoning or Gastric Issue";
            severity = "Medium";
            advice = "Stay hydrated, eat light food (BRAT diet). Consult doctor if symptoms persist for more than 24 hours.";
        }
        else if(symptoms.includes('headache') && symptoms.includes('fatigue')) {
            prediction = "😴 Stress or Tension";
            severity = "Low";
            advice = "Take rest, practice deep breathing, reduce screen time. Consult if headaches persist.";
        }
        else if(symptoms.includes('sore_throat') && symptoms.includes('cough')) {
            prediction = "🦠 Upper Respiratory Infection";
            severity = "Low";
            advice = "Gargle with salt water, drink warm fluids, take rest. Consult if symptoms persist.";
        }
        else {
            prediction = "🤔 General Symptoms";
            severity = "Low";
            advice = "Monitor your symptoms. Take rest and stay hydrated. Consult doctor if condition worsens.";
        }
        
        // Get severity color
        let severityColor = severity === 'High' ? '#dc2626' : (severity === 'Medium' ? '#f59e0b' : '#0d9488');
        
        resultContent.innerHTML = `
            <div style="margin-bottom: 15px;">
                <strong><i class="fas fa-robot"></i> AI Analysis Results:</strong>
            </div>
            <div style="background: #1e293b; padding: 15px; border-radius: 12px; margin-bottom: 15px;">
                <strong>📋 Selected Symptoms:</strong> ${symptoms.map(s => s.replace('_', ' ')).join(', ')}
            </div>
            <div style="margin-bottom: 15px;">
                <strong>🏥 Possible Condition:</strong><br>
                <span style="font-size: 1.2rem; font-weight: bold; color: #0d9488;">${prediction}</span>
            </div>
            <div style="margin-bottom: 15px;">
                <strong>⚠️ Severity Level:</strong><br>
                <span style="background: ${severityColor}; padding: 4px 15px; border-radius: 20px; display: inline-block;">${severity}</span>
            </div>
            <div style="margin-bottom: 15px;">
                <strong>💡 Medical Advice:</strong><br>
                <p style="margin-top: 8px;">${advice}</p>
            </div>
            ${urgency === 'emergency' ? '<div style="background: #dc2626; padding: 10px; border-radius: 8px; text-align: center;"><strong>🚨 SEEK EMERGENCY CARE IMMEDIATELY 🚨</strong></div>' : ''}
            <hr style="margin: 15px 0; border-color: #334155;">
            <small style="color: #94a3b8;"><i class="fas fa-info-circle"></i> This is an AI-powered prediction based on common symptom patterns. Always consult a qualified medical professional for accurate diagnosis and treatment.</small>
        `;
        
        resultBox.classList.add('show');
    }, 1000);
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