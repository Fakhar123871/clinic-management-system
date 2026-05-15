// clinic_management/js/main.js

// Mobile sidebar toggle
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const isVisible = sidebar.style.transform === 'translateX(0px)' || getComputedStyle(sidebar).transform !== 'matrix(-1, 0, 0, 1, 0, 0)';
            if (window.innerWidth <= 992) {
                if (sidebar.style.transform === 'translateX(0px)') {
                    sidebar.style.transform = 'translateX(-100%)';
                } else {
                    sidebar.style.transform = 'translateX(0px)';
                }
            }
        });
    }

    // handle window resize: reset if needed
    window.addEventListener('resize', function() {
        if (window.innerWidth > 992 && sidebar) {
            sidebar.style.transform = '';
        } else if (window.innerWidth <= 992 && sidebar) {
            if (sidebar.style.transform !== 'translateX(0px)') sidebar.style.transform = 'translateX(-100%)';
        }
    });

    // Simple notification simulation
    const bell = document.querySelector('.notification-bell');
    if(bell) {
        bell.addEventListener('click', () => {
            alert("You have 3 new notifications: Appointment reminders & lab reports.");
        });
    }

    // dynamic footer year optional (just for demo)
    console.log("Clinic Management System ready with AI Chat assistant");
});