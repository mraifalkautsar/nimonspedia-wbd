(function() {
    'use strict';

    // This function is needed to convert the VAPID public key string to a Uint8Array
    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding)
            .replace(/-/g, '+')
            .replace(/_/g, '/');

        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);

        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }

    // Sends the subscription object to our backend
    async function sendSubscriptionToBackend(subscription) {
        try {
            const response = await fetch('/node/api/push/subscribe', {
                method: 'POST',
                body: JSON.stringify(subscription),
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'include' // Important for sending the session cookie
            });

            if (!response.ok) {
                const errorData = await response.json();
                console.error('Failed to send push subscription to backend:', errorData.error);
            } else {
                console.log('Push subscription sent to backend successfully.');
            }
        } catch (error) {
            console.error('Error sending push subscription to backend:', error);
        }
    }

    /**
     * The main function to register the service worker, request permission,
     * and subscribe the user to push notifications.
     */
    async function subscribeUserToPush() {
        if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
            console.warn('Push messaging is not supported by this browser.');
            return;
        }

        try {
            const registration = await navigator.serviceWorker.register('/sw.js');
            // Wait for the service worker to be ready
            await navigator.serviceWorker.ready;

            let subscription = await registration.pushManager.getSubscription();

            if (subscription === null) {
                // No subscription exists, so ask for permission and create one
                const permission = await Notification.requestPermission();
                if (permission !== 'granted') {
                    console.warn('Notification permission not granted.');
                    return;
                }

                // Get the VAPID public key from our server
                const response = await fetch('/node/api/push/vapidPublicKey');
                if (!response.ok) {
                    throw new Error('Could not fetch VAPID public key from server.');
                }
                const vapidPublicKey = await response.text();

                if (!vapidPublicKey) {
                    console.error('VAPID public key not found or empty.');
                    return;
                }

                const applicationServerKey = urlBase64ToUint8Array(vapidPublicKey);
                
                // Subscribe the user
                subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey,
                });
                
                // Send the new subscription to the backend
                await sendSubscriptionToBackend(subscription);
            } else {
                // We have a subscription, but it's good practice to send it to the backend
                // every time the user visits, in case our backend DB was cleared.
                await sendSubscriptionToBackend(subscription);
            }
        } catch (error) {
            console.error('Failed to subscribe to push notifications:', error);
        }
    }
    
    // Expose the function to the global scope so it can be called from other scripts
    window.initializePushNotifications = subscribeUserToPush;

})();
