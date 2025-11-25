<div x-data="notificationBell()" class="relative">
    <!-- Bell Icon -->
    <button @click="toggleNotifications" 
            class="relative p-2 text-gray-500 hover:text-gray-700 transition-colors">
        <i class="fas fa-bell text-xl"></i>
        <template x-if="unreadCount > 0">
            <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full animate-pulse"></span>
        </template>
    </button>

    <!-- Notification Dropdown -->
    <div x-show="isOpen" 
         @click.away="isOpen = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform scale-95"
         x-transition:enter-end="opacity-100 transform scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 transform scale-100"
         x-transition:leave-end="opacity-0 transform scale-95"
         class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-200 z-50 max-h-96 overflow-y-auto">
        
        <!-- Header -->
        <div class="px-4 py-3 border-b border-gray-200 bg-gray-50 rounded-t-lg">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700">Notifications</h3>
                <div class="flex space-x-2">
                    <button @click="startPolling" 
                            class="text-xs text-green-500 hover:text-green-700 font-medium"
                            :class="{'opacity-50': isPolling}">
                        <i class="fas fa-sync-alt mr-1" :class="{'animate-spin': isPolling}"></i>
                        Live
                    </button>
                    <button @click="markAllAsRead" 
                            class="text-xs text-blue-500 hover:text-blue-700 font-medium">
                        Mark all read
                    </button>
                </div>
            </div>
        </div>

        <!-- Notifications List -->
        <div class="divide-y divide-gray-100">
            <template x-if="notifications.length === 0">
                <div class="px-4 py-6 text-center text-gray-500">
                    <i class="fas fa-bell-slash text-2xl mb-2"></i>
                    <p class="text-sm">No notifications</p>
                    <p class="text-xs mt-1" x-text="isPolling ? 'Listening for new tickets...' : 'Click Live to start listening'"></p>
                </div>
            </template>

            <template x-for="(notification, index) in notifications" :key="notification.id">
                <div class="px-4 py-3 hover:bg-gray-50 transition-colors"
                     :class="{'bg-blue-50': !notification.read}">
                    <div class="flex items-start space-x-3">
                        <!-- Icon based on priority -->
                        <div class="flex-shrink-0">
                            <i class="fas fa-ticket-alt mt-1" 
                               :class="{
                                   'text-red-500': notification.priority === 'critical' || notification.priority === 'high',
                                   'text-yellow-500': notification.priority === 'medium',
                                   'text-green-500': notification.priority === 'low',
                                   'text-blue-500': !notification.priority
                               }"></i>
                        </div>
                        
                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900" x-text="notification.message"></p>
                            <div class="flex items-center mt-1 text-xs text-gray-500">
                                <template x-if="notification.priority">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium mr-2"
                                          :class="{
                                              'bg-red-100 text-red-800': notification.priority === 'critical' || notification.priority === 'high',
                                              'bg-yellow-100 text-yellow-800': notification.priority === 'medium',
                                              'bg-green-100 text-green-800': notification.priority === 'low'
                                          }"
                                          x-text="notification.priority.charAt(0).toUpperCase() + notification.priority.slice(1)"></span>
                                </template>
                                <span x-text="notification.created_at"></span>
                            </div>
                            <div class="mt-2 flex space-x-2">
                                <a :href="`/tickets/${notification.id}`" 
                                   class="text-xs bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded transition-colors">
                                    View Ticket
                                </a>
                                <button @click="markAsRead(notification.id)" 
                                        class="text-xs bg-gray-500 hover:bg-gray-600 text-white px-2 py-1 rounded transition-colors">
                                    Mark Read
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Footer -->
        <div class="px-4 py-2 border-t border-gray-200 bg-gray-50 rounded-b-lg">
            <div class="flex justify-between items-center text-xs text-gray-500">
                <span x-text="`${unreadCount} unread`"></span>
                <a href="{{ route('tickets.index') }}" 
                   class="text-blue-500 hover:text-blue-700 font-medium">
                    View All Tickets
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function notificationBell() {
    return {
        isOpen: false,
        isPolling: false,
        notifications: [],
        unreadCount: 0,
        pollInterval: null,
        lastCheck: new Date().toISOString(),
        
        init() {
            this.loadInitialNotifications();
        },
        
        toggleNotifications() {
            this.isOpen = !this.isOpen;
            if (this.isOpen && !this.isPolling) {
                this.startPolling();
            }
        },
        
        async loadInitialNotifications() {
            try {
                const response = await fetch('/api/notifications/tickets?last_check=' + new Date(Date.now() - 5 * 60 * 1000).toISOString());
                const data = await response.json();
                
                data.new_tickets.forEach(ticket => {
                    this.addNotification(ticket);
                });
                
                this.lastCheck = data.last_check;
            } catch (error) {
                console.error('Failed to load notifications:', error);
            }
        },
        
        async startPolling() {
            if (this.isPolling) return;
            
            this.isPolling = true;
            
            // Poll every 10 seconds
            this.pollInterval = setInterval(async () => {
                try {
                    const response = await fetch('/api/notifications/tickets?last_check=' + this.lastCheck);
                    const data = await response.json();
                    
                    if (data.new_tickets.length > 0) {
                        data.new_tickets.forEach(ticket => {
                            this.addNotification(ticket);
                            this.showBrowserNotification(ticket);
                        });
                        
                        this.updateDashboardStats(data);
                        this.lastCheck = data.last_check;
                    }
                } catch (error) {
                    console.error('Polling error:', error);
                }
            }, 10000); // 10 seconds
        },
        
        stopPolling() {
            if (this.pollInterval) {
                clearInterval(this.pollInterval);
                this.pollInterval = null;
            }
            this.isPolling = false;
        },
        
        addNotification(ticketData) {
            const notification = {
                id: ticketData.id,
                message: ticketData.message,
                priority: ticketData.priority,
                created_at: ticketData.created_at,
                read: false,
                type: 'new_ticket'
            };
            
            this.notifications.unshift(notification);
            this.unreadCount++;
            
            // Auto-remove notification after 30 seconds
            setTimeout(() => {
                this.removeNotification(notification.id);
            }, 30000);
        },
        
        removeNotification(notificationId) {
            const index = this.notifications.findIndex(n => n.id === notificationId);
            if (index !== -1) {
                const notification = this.notifications[index];
                if (!notification.read) {
                    this.unreadCount--;
                }
                this.notifications.splice(index, 1);
            }
        },
        
        showBrowserNotification(ticket) {
            if ('Notification' in window && Notification.permission === 'granted') {
                new Notification('New Ticket Created', {
                    body: ticket.message,
                    icon: '/favicon.ico',
                    tag: `ticket-${ticket.id}`
                });
            }
        },
        
        updateDashboardStats(data) {
            // Update dashboard stats
            const totalTicketsEl = document.querySelector('[data-total-tickets]');
            const openTicketsEl = document.querySelector('[data-open-tickets]');
            
            if (totalTicketsEl && data.total_tickets !== undefined) {
                totalTicketsEl.textContent = data.total_tickets;
                totalTicketsEl.parentElement.classList.add('animate-pulse');
                setTimeout(() => totalTicketsEl.parentElement.classList.remove('animate-pulse'), 1000);
            }
            
            if (openTicketsEl && data.open_tickets !== undefined) {
                openTicketsEl.textContent = data.open_tickets;
                openTicketsEl.parentElement.classList.add('animate-pulse');
                setTimeout(() => openTicketsEl.parentElement.classList.remove('animate-pulse'), 1000);
            }
        },
        
        markAsRead(notificationId) {
            const notification = this.notifications.find(n => n.id === notificationId);
            if (notification && !notification.read) {
                notification.read = true;
                this.unreadCount--;
            }
        },
        
        markAllAsRead() {
            this.notifications.forEach(notification => {
                if (!notification.read) {
                    notification.read = true;
                }
            });
            this.unreadCount = 0;
        },
        
        requestNotificationPermission() {
            if ('Notification' in window && Notification.permission === 'default') {
                Notification.requestPermission();
            }
        }
    }
}

// Request notification permission on page load
document.addEventListener('DOMContentLoaded', function() {
    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission().then(function(permission) {
            console.log('Notification permission:', permission);
        });
    }
});
</script>