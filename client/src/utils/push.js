import apiClient from './apiClient'; // Using the general purpose API client

/**
 * Converts a VAPID public key string into a Uint8Array.
 * @param {string} base64String
 * @returns {Uint8Array}
 */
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

/**
 * Registers the service worker and subscribes the user to push notifications.
 * It checks for existing subscriptions and only creates a new one if needed.
 */
export async function subscribeUserToPush() {
    if (!('serviceWorker' in navigator) || !('PushManager'in window)) {
        console.warn('Push messaging is not supported by this browser.');
        return;
    }

    try {
        const registration = await navigator.serviceWorker.register('/sw.js');
        console.log('Service Worker registered with scope:', registration.scope);

        let subscription = await registration.pushManager.getSubscription();

        if (subscription === null) {
            console.log('No push subscription found, creating new one.');
            
            const permission = await window.Notification.requestPermission();
            if (permission !== 'granted') {
                console.warn('Notification permission not granted.');
                return;
            }

            const vapidPublicKey = import.meta.env.VITE_VAPID_PUBLIC_KEY;
            if (!vapidPublicKey) {
                console.error('VITE_VAPID_PUBLIC_KEY is not defined in your .env file.');
                return;
            }

            const applicationServerKey = urlBase64ToUint8Array(vapidPublicKey);

            subscription = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey,
            });

            console.log('New push subscription created:', subscription);
            await sendSubscriptionToBackend(subscription);
        } else {
            console.log('User is already subscribed to push notifications.');
        }
    } catch (error) {
        console.error('Failed to subscribe to push notifications:', error);
    }
}

/**
 * Sends the subscription object to the Node.js backend to be stored.
 * @param {PushSubscription} subscription
 */
async function sendSubscriptionToBackend(subscription) {
    try {
        // This needs an API client that is authenticated for the node backend
        // Assuming there is a generic client that handles auth headers
        await apiClient.post('/node/api/push/subscribe', subscription.toJSON());
        console.log('Push subscription successfully sent to the backend.');
    } catch (error) {
        console.error('Failed to send push subscription to backend:', error);
    }
}
