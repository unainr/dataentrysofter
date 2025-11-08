/**
 * Time Restriction Monitor
 * Monitors user's login time restrictions on the client side
 * and automatically logs out users when their time expires
 */

class TimeRestrictionMonitor {
    constructor() {
        this.checkInterval = null;
        this.warningShown = false;
        this.logoutWarningTime = 5 * 60 * 1000; // 5 minutes before logout
        this.checkFrequency = 30 * 1000; // Check every 30 seconds
        
        this.init();
    }

    init() {
        // Get user time restriction data from meta tags or global variables
        this.getUserTimeRestrictions();
        
        if (this.hasTimeRestrictions()) {
            this.startMonitoring();
        }
    }

    getUserTimeRestrictions() {
        // Try to get from meta tags first
        const timeRestrictionsEnabled = document.querySelector('meta[name="time-restrictions-enabled"]');
        const loginStartTime = document.querySelector('meta[name="login-start-time"]');
        const loginEndTime = document.querySelector('meta[name="login-end-time"]');
        const userTimezone = document.querySelector('meta[name="user-timezone"]');
        const userRole = document.querySelector('meta[name="user-role"]');

        this.timeRestrictionsEnabled = timeRestrictionsEnabled ? timeRestrictionsEnabled.content === 'true' : false;
        this.loginStartTime = loginStartTime ? loginStartTime.content : null;
        this.loginEndTime = loginEndTime ? loginEndTime.content : null;
        this.userTimezone = userTimezone ? userTimezone.content : 'Asia/Karachi';
        this.userRole = userRole ? userRole.content : 'user';

        // Try to get from global window variables as fallback
        if (window.userTimeRestrictions) {
            this.timeRestrictionsEnabled = window.userTimeRestrictions.enabled || false;
            this.loginStartTime = window.userTimeRestrictions.startTime || null;
            this.loginEndTime = window.userTimeRestrictions.endTime || null;
            this.userTimezone = window.userTimeRestrictions.timezone || 'Asia/Karachi';
            this.userRole = window.userTimeRestrictions.role || 'user';
        }
    }

    hasTimeRestrictions() {
        // Admins and Super Admins are not affected by time restrictions
        if (this.userRole === 'admin' || this.userRole === 'superadmin') {
            return false;
        }

        return this.timeRestrictionsEnabled && this.loginStartTime && this.loginEndTime;
    }

    startMonitoring() {
        console.log('Starting time restriction monitoring...');
        
        // Initial check
        this.checkTimeRestrictions();
        
        // Set up periodic checking
        this.checkInterval = setInterval(() => {
            this.checkTimeRestrictions();
        }, this.checkFrequency);

        // Also check when the page becomes visible again (user switches back to tab)
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                this.checkTimeRestrictions();
            }
        });

        // Check when user interacts with the page
        ['click', 'keydown', 'mousemove'].forEach(event => {
            document.addEventListener(event, this.throttle(() => {
                this.checkTimeRestrictions();
            }, 10000)); // Throttle to once every 10 seconds
        });
    }

    checkTimeRestrictions() {
        if (!this.hasTimeRestrictions()) {
            return;
        }

        const now = new Date();
        const currentTime = this.formatTime(now);
        const isWithinAllowedTime = this.isTimeWithinRange(currentTime, this.loginStartTime, this.loginEndTime);

        console.log('Time restriction check:', {
            currentTime,
            startTime: this.loginStartTime,
            endTime: this.loginEndTime,
            isWithinAllowedTime,
            timezone: this.userTimezone
        });

        if (!isWithinAllowedTime) {
            this.handleTimeExpired();
        } else {
            // Check if we're approaching the end time
            const timeUntilExpiry = this.getTimeUntilExpiry(currentTime, this.loginEndTime);
            if (timeUntilExpiry > 0 && timeUntilExpiry <= this.logoutWarningTime && !this.warningShown) {
                this.showExpiryWarning(timeUntilExpiry);
            }
        }
    }

    isTimeWithinRange(currentTime, startTime, endTime) {
        // Convert times to minutes for easier comparison
        const current = this.timeToMinutes(currentTime);
        const start = this.timeToMinutes(startTime);
        const end = this.timeToMinutes(endTime);

        if (start <= end) {
            // Same day range (e.g., 09:00 to 17:00)
            return current >= start && current <= end;
        } else {
            // Cross-midnight range (e.g., 22:00 to 06:00)
            return current >= start || current <= end;
        }
    }

    timeToMinutes(timeString) {
        const [hours, minutes] = timeString.split(':').map(Number);
        return hours * 60 + minutes;
    }

    formatTime(date) {
        return date.toLocaleTimeString('en-GB', {
            hour12: false,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            timeZone: this.userTimezone
        });
    }

    getTimeUntilExpiry(currentTime, endTime) {
        const current = this.timeToMinutes(currentTime);
        const end = this.timeToMinutes(endTime);
        
        let diff;
        if (end > current) {
            diff = end - current;
        } else {
            // Next day
            diff = (24 * 60) - current + end;
        }
        
        return diff * 60 * 1000; // Convert to milliseconds
    }

    showExpiryWarning(timeUntilExpiry) {
        this.warningShown = true;
        const minutes = Math.ceil(timeUntilExpiry / (60 * 1000));
        
        const warningMessage = `Your session will expire in ${minutes} minute(s). Please save your work.`;
        
        // Show browser notification if permitted
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification('Session Expiry Warning', {
                body: warningMessage,
                icon: '/favicon.ico'
            });
        }

        // Show in-page alert
        this.showAlert(warningMessage, 'warning');
        
        console.warn('Session expiry warning:', warningMessage);
    }

    handleTimeExpired() {
        console.error('Time restriction expired - logging out user');
        
        // Clear the monitoring interval
        if (this.checkInterval) {
            clearInterval(this.checkInterval);
        }

        // Show immediate logout message
        this.showAlert('Your login time has expired. You will be logged out now.', 'error');

        // Force logout after a short delay
        setTimeout(() => {
            this.forceLogout();
        }, 2000);
    }

    forceLogout() {
        // Clear all local storage and session storage
        localStorage.clear();
        sessionStorage.clear();

        // Make a request to logout endpoint
        fetch('/logout', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            credentials: 'same-origin'
        }).then(() => {
            // Redirect to login page
            window.location.href = '/login?reason=time_expired';
        }).catch(() => {
            // If logout request fails, still redirect
            window.location.href = '/login?reason=time_expired';
        });
    }

    showAlert(message, type = 'info') {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.time-restriction-alert');
        existingAlerts.forEach(alert => alert.remove());

        // Create new alert
        const alert = document.createElement('div');
        alert.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show time-restriction-alert`;
        alert.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            max-width: 500px;
        `;
        
        alert.innerHTML = `
            <i class="fas fa-clock me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(alert);

        // Auto-remove after 10 seconds for non-error alerts
        if (type !== 'error') {
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.remove();
                }
            }, 10000);
        }
    }

    throttle(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        }
    }

    destroy() {
        if (this.checkInterval) {
            clearInterval(this.checkInterval);
        }
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Only initialize if user is authenticated
    if (document.querySelector('meta[name="user-authenticated"]')?.content === 'true') {
        window.timeRestrictionMonitor = new TimeRestrictionMonitor();
    }
});

// Clean up when page is unloaded
window.addEventListener('beforeunload', function() {
    if (window.timeRestrictionMonitor) {
        window.timeRestrictionMonitor.destroy();
    }
});