@props(['unreadCount' => 0])

<div class="notification-bell position-relative">
    <button id="notificationBellBtn" class="btn btn-link position-relative p-2 text-decoration-none" style="color: white !important;">
        <i class="fas fa-bell fs-5"></i>
        <span id="notificationBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; min-width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; {{ $unreadCount > 0 ? '' : 'display: none !important;' }}">{{ $unreadCount }}</span>
    </button>

    <div id="notificationDropdown" class="position-absolute end-0 mt-2" style="width: 320px; z-index: 1050; display: none;">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-white">Notifications</h6>
                    <button id="markAllReadBtn" class="btn btn-sm btn-outline-light">Mark all read</button>
                </div>
            </div>
            
            <div class="card-body p-0" style="max-height: 300px; overflow-y: auto;" id="notifications-list">
                <!-- Notifications will be loaded here -->
                <div class="text-center p-4 text-muted">
                    <div class="spinner-border spinner-border-sm text-primary mx-auto" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 mb-0">Loading notifications...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Notification bell script loaded');
    
    const notificationBell = document.querySelector('.notification-bell');
    const notificationBellBtn = document.getElementById('notificationBellBtn');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationBadge = document.getElementById('notificationBadge');
    const notificationsList = document.getElementById('notifications-list');
    const markAllReadBtn = document.getElementById('markAllReadBtn');
    
    if (!notificationBellBtn) {
        console.error('Notification bell button not found');
        return;
    }
    
    console.log('Notification bell elements found:', {
        bell: notificationBell,
        btn: notificationBellBtn,
        dropdown: notificationDropdown,
        badge: notificationBadge
    });
    
    // Toggle dropdown
    notificationBellBtn.addEventListener('click', function(e) {
        e.preventDefault();
        console.log('Notification bell clicked');
        const isVisible = notificationDropdown.style.display !== 'none';
        notificationDropdown.style.display = isVisible ? 'none' : 'block';
        
        if (!isVisible) {
            loadNotifications();
        }
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!notificationBell.contains(e.target)) {
            notificationDropdown.style.display = 'none';
        }
    });
    
    // Load notifications
    loadNotifications();
    
    // Set up real-time updates
    setupRealtimeNotifications();
    
    function loadNotifications() {
        console.log('Loading notifications...');
        fetch('/admin/notifications/unread')
            .then(response => response.json())
            .then(data => {
                console.log('Notifications loaded:', data);
                updateNotificationsList(data.notifications);
                updateUnreadCount(data.count);
            })
            .catch(error => {
                console.error('Error loading notifications:', error);
                // Show error message in dropdown
                notificationsList.innerHTML = `
                    <div class="text-center p-4 text-muted">
                        <i class="fas fa-exclamation-triangle text-warning fs-1 mb-3"></i>
                        <p class="mb-0">Error loading notifications</p>
                        <small class="text-muted">${error.message}</small>
                    </div>
                `;
            });
    }
    
    function updateNotificationsList(notifications) {
        if (notifications.length === 0) {
            notificationsList.innerHTML = `
                <div class="text-center p-4 text-muted">
                    <i class="fas fa-inbox fs-1 mb-3 text-muted"></i>
                    <p class="mb-0">No new notifications</p>
                </div>
            `;
        } else {
            notificationsList.innerHTML = notifications.map(notification => `
                <div class="border-bottom p-3 notification-item" style="cursor: pointer;" onclick="markAsRead(${notification.id})">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 me-3">
                            <div class="bg-primary rounded-circle" style="width: 8px; height: 8px; margin-top: 6px;"></div>
                        </div>
                        <div class="flex-grow-1">
                            <p class="mb-1 fw-semibold text-dark">${notification.title}</p>
                            <p class="mb-1 text-muted small">${notification.message}</p>
                            <small class="text-muted">${new Date(notification.created_at).toLocaleString()}</small>
                        </div>
                    </div>
                </div>
            `).join('');
        }
    }
    
    function updateUnreadCount(count) {
        console.log('Updating unread count:', count);
        notificationBadge.textContent = count;
        if (count > 0) {
            notificationBadge.style.display = 'flex';
        } else {
            notificationBadge.style.display = 'none';
        }
    }
    
    function markAsRead(notificationId) {
        console.log('Marking notification as read:', notificationId);
        fetch(`/admin/notifications/${notificationId}/read`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            console.log('Notification marked as read:', data);
            updateUnreadCount(data.unread_count);
            loadNotifications();
        })
        .catch(error => {
            console.error('Error marking notification as read:', error);
        });
    }
    
    // Mark all as read button
    if (markAllReadBtn) {
        markAllReadBtn.addEventListener('click', function() {
            console.log('Marking all notifications as read');
            fetch('/admin/notifications/mark-all-read', {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                console.log('All notifications marked as read:', data);
                updateUnreadCount(0);
                loadNotifications();
            })
            .catch(error => {
                console.error('Error marking all notifications as read:', error);
            });
        });
    }
    
    function setupRealtimeNotifications() {
        // Connect to Pusher for real-time notifications
        if (typeof Pusher !== 'undefined') {
            console.log('Setting up Pusher for real-time notifications');
            const pusher = new Pusher('{{ config("broadcasting.connections.pusher.key") }}', {
                cluster: '{{ config("broadcasting.connections.pusher.options.cluster") }}',
                encrypted: true
            });
            
            const channel = pusher.subscribe('private-user.{{ Auth::id() }}');
            
            channel.bind('App\\Events\\PaymentReceived', function(data) {
                console.log('Payment received notification:', data);
                showToastNotification(data.title, data.message);
                loadNotifications();
            });
            
            channel.bind('App\\Events\\InvoiceDue', function(data) {
                console.log('Invoice due notification:', data);
                showToastNotification(data.title, data.message);
                loadNotifications();
            });
            
            channel.bind('App\\Events\\PaymentReminder', function(data) {
                console.log('Payment reminder notification:', data);
                showToastNotification(data.title, data.message);
                loadNotifications();
            });
        } else {
            console.log('Pusher not available for real-time notifications');
        }
    }
    
    function showToastNotification(title, message) {
        console.log('Showing toast notification:', title, message);
        // Create toast notification
        const toast = document.createElement('div');
        toast.className = 'position-fixed top-0 end-0 p-3';
        toast.style.zIndex = '9999';
        toast.innerHTML = `
            <div class="toast show" role="alert">
                <div class="toast-header bg-success text-white">
                    <strong class="me-auto">Success</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    <strong>${title}</strong><br>
                    ${message}
                </div>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Remove toast after 5 seconds
        setTimeout(() => {
            if (toast.parentElement) {
                toast.remove();
            }
        }, 5000);
    }
    
    // Make functions globally available
    window.markAsRead = markAsRead;
    
    console.log('Notification bell initialization complete');
});
</script>
