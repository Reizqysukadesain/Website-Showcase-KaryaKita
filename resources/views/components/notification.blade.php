<style>
    .notification {
        position: fixed;
        top: 26px;
        right: 26px;
        max-width: 420px;
        border-radius: 20px;
        padding: 18px 24px;
        background: white;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.18);
        display: flex;
        align-items: flex-start;
        gap: 16px;
        z-index: 10000;
        animation: slideInRight 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideOutRight {
        to {
            opacity: 0;
            transform: translateX(100px);
        }
    }

    .notification.closing {
        animation: slideOutRight 0.35s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }

    .notification-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .notification.create .notification-icon {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
    }

    .notification.edit .notification-icon {
        background: linear-gradient(135deg, #cffafe 0%, #86efac 100%);
        color: #0369a1;
    }

    .notification.delete .notification-icon {
        background: linear-gradient(135deg, #fee2e2 0%, #fca5a5 100%);
        color: #991b1b;
    }

    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-title {
        font-weight: 700;
        color: #0f172a;
        font-size: 0.98rem;
        margin-bottom: 4px;
    }

    .notification-message {
        color: #475569;
        font-size: 0.88rem;
        line-height: 1.5;
        word-wrap: break-word;
    }

    .notification-close {
        background: none;
        border: none;
        cursor: pointer;
        color: #94a3b8;
        font-size: 1.3rem;
        padding: 0;
        flex-shrink: 0;
        transition: color 0.2s ease;
    }

    .notification-close:hover {
        color: #475569;
    }

    @media (max-width: 640px) {
        .notification {
            top: 16px;
            right: 16px;
            left: 16px;
            max-width: none;
            padding: 16px 20px;
        }
    }
</style>

@if(session('success'))
    <div class="notification create" id="notification" role="alert">
        <div class="notification-icon">✓</div>
        <div class="notification-content">
            <div class="notification-title">Berhasil!</div>
            <div class="notification-message">{{ session('success') }}</div>
        </div>
        <button class="notification-close" aria-label="Tutup notifikasi" onclick="closeNotification()">×</button>
    </div>

    <script>
        function closeNotification() {
            var notif = document.getElementById('notification');
            if (notif) {
                notif.classList.add('closing');
                setTimeout(function() {
                    notif.remove();
                }, 350);
            }
        }

        // Auto-close after 5 seconds
        setTimeout(closeNotification, 5000);

        // Detect action type from URL or message
        var notif = document.getElementById('notification');
        if (notif) {
            detectedAction = 'create';
            if (window.location.pathname.includes('edit') || document.body.innerHTML.includes('edit')) {
                detectedAction = 'edit';
            } else if (window.location.pathname.includes('destroy') || window.location.search.includes('delete')) {
                detectedAction = 'delete';
            }
            notif.className = 'notification ' + detectedAction;
        }
    </script>
@endif
