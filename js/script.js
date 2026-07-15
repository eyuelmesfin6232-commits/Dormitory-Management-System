// ============================================
// Dormitory Management System - JavaScript
// ============================================

// Toggle mobile sidebar
function toggleSidebar() {
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
}

// Confirm before deleting something
function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this?');
}

// Auto-hide alert messages after 4 seconds
document.addEventListener('DOMContentLoaded', function() {
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function() {
                alert.style.display = 'none';
            }, 300);
        }, 4000);
    });
});
