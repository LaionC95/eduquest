/**
 * EduQuest - Main JavaScript
 * Funciones globales y utilidades
 */

document.addEventListener('DOMContentLoaded', function() {

    // Auto-dismiss alerts after 5 seconds
    document.querySelectorAll('.alert').forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s, transform 0.5s';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function() { alert.remove(); }, 500);
        }, 5000);
    });

    // Close modal on overlay click
    document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                overlay.classList.remove('active');
            }
        });
    });

    // Close modal on ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.active').forEach(function(m) {
                m.classList.remove('active');
            });
        }
    });

    // Close sidebar on mobile when clicking outside
    document.addEventListener('click', function(e) {
        const sidebar = document.getElementById('sidebar');
        const toggle = document.querySelector('.mobile-toggle');
        if (sidebar && sidebar.classList.contains('open') &&
            !sidebar.contains(e.target) && !toggle.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    });

    // Animate elements on scroll
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.style.animationPlayState = 'running';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.animate-in').forEach(function(el) {
        observer.observe(el);
    });
});

/**
 * Helper: AJAX POST request
 */
function ajaxPost(url, data, callback) {
    const fd = new FormData();
    for (const key in data) {
        fd.append(key, data[key]);
    }

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (csrfMeta) {
        fd.append('_csrf_token', csrfMeta.content);
    }

    fetch(url, {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) { callback(data); })
    .catch(function(err) {
        console.error('AJAX Error:', err);
        callback({ success: false, message: 'Error de conexión' });
    });
}

/**
 * Helper: Show toast notification
 */
function showToast(message, type) {
    type = type || 'info';
    const colors = {
        success: { bg: 'rgba(34,197,94,0.15)', border: 'rgba(34,197,94,0.3)', color: '#4ADE80', icon: '✅' },
        error: { bg: 'rgba(239,68,68,0.15)', border: 'rgba(239,68,68,0.3)', color: '#FCA5A5', icon: '❌' },
        info: { bg: 'rgba(59,130,246,0.15)', border: 'rgba(59,130,246,0.3)', color: '#93C5FD', icon: 'ℹ️' }
    };
    const c = colors[type] || colors.info;

    const toast = document.createElement('div');
    toast.style.cssText = 'position:fixed;top:20px;right:20px;z-index:10000;padding:14px 20px;border-radius:14px;font-family:Nunito,sans-serif;font-size:14px;font-weight:600;display:flex;align-items:center;gap:10px;animation:fadeInUp 0.3s ease;max-width:400px;';
    toast.style.background = c.bg;
    toast.style.border = '1px solid ' + c.border;
    toast.style.color = c.color;
    toast.innerHTML = c.icon + ' ' + message;

    document.body.appendChild(toast);
    setTimeout(function() {
        toast.style.transition = 'opacity 0.3s, transform 0.3s';
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-10px)';
        setTimeout(function() { toast.remove(); }, 300);
    }, 4000);
}

/**
 * Helper: Confirm dialog
 */
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

/**
 * Helper: Format number with commas
 */
function formatNumber(n) {
    return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}
