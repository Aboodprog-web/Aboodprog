// Main JS for AboodProg
// Sidebar nav toggle for mobile
window.addEventListener('DOMContentLoaded', function() {
    var navToggle = document.getElementById('nav-toggle');
    var sidebarNav = document.getElementById('sidebar-nav');
    if(navToggle && sidebarNav) {
        navToggle.onclick = function() {
            sidebarNav.style.display = 'block';
        };
    }
});
