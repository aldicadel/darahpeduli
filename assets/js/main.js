/**
 * DarahPeduli - Custom JavaScript
 * File ini berisi script kustom untuk melengkapi fungsionalitas UI.
 */

document.addEventListener("DOMContentLoaded", function() {
    
    // 1. Smooth Scrolling untuk link anchor (jika ada)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if(targetId !== '#') {
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // 2. Efek transisi navbar saat di-scroll
    const navbar = document.querySelector('.clay-navbar');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.style.background = 'var(--bg-gray)';
                navbar.style.boxShadow = '0 10px 20px rgba(0,0,0,0.1), inset 0 -2px 4px rgba(255,255,255,0.7)';
            } else {
                navbar.style.background = 'var(--bg-gray)';
                navbar.style.boxShadow = '0 8px 16px rgba(0,0,0,0.05), inset 0 -2px 4px rgba(255,255,255,0.5)';
            }
        });
    }

});
