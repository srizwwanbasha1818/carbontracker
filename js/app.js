// Main Application JavaScript
// This file contains utility functions and initialization code

// Utility function to format date
function formatDate(date) {
    const d = new Date(date);
    return d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
}

// Utility function to get carbon footprint level
function getFootprintLevel(emission) {
    if (emission < 50) return { level: 'Low', color: '#2d6a4f', icon: '🌱' };
    if (emission < 100) return { level: 'Medium', color: '#f39c12', icon: '⚠️' };
    return { level: 'High', color: '#c0392b', icon: '🔴' };
}

// Utility function to calculate trees needed to offset
function calculateTreesToOffset(emission) {
    // Average tree absorbs 21 kg CO2 per year
    return Math.ceil(emission / 21);
}

// Smooth scroll for anchor links
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
    
    // Add animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.feature-card, .stat-card, .tip-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });
    
    // Add animate-in class style
    const style = document.createElement('style');
    style.textContent = `
        .animate-in {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
    `;
    document.head.appendChild(style);
});

// Export functions for use in other files
window.formatDate = formatDate;
window.getFootprintLevel = getFootprintLevel;
window.calculateTreesToOffset = calculateTreesToOffset;