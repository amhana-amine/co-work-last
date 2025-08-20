// Custom Chatify configuration for development without Pusher
$(document).ready(function() {
    // Override Pusher functionality for development
    if (typeof window.chatify !== 'undefined' && !window.chatify.pusher.enabled) {
        console.log('Chatify running in development mode without real-time features');
        
        // Mock Pusher functionality
        window.pusher = {
            subscribe: function(channel) {
                console.log('Mock: Subscribed to channel', channel);
                return {
                    bind: function(event, callback) {
                        console.log('Mock: Bound to event', event);
                    }
                };
            },
            unsubscribe: function(channel) {
                console.log('Mock: Unsubscribed from channel', channel);
            }
        };
        
        // Auto-refresh messages every 10 seconds in development
        setInterval(function() {
            if (typeof fetchMessages === 'function' && getMessengerId()) {
                fetchMessages(getMessengerId(), null, false);
            }
        }, 10000);
    }
    
    // Enhance UI for better development experience
    $('.messenger-search').attr('placeholder', 'Search users...');
    
    // Add development notice
    if (!window.chatify.pusher.enabled) {
        $('.m-header .messenger-headTitle').after(
            '<small style="color: #888; font-size: 10px; margin-left: 10px;">(Dev Mode)</small>'
        );
    }
});
