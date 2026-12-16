/*
 * SI-RH — Service worker des notifications push.
 * Reçoit les messages envoyés par App\Services\WebPush\WebPushService
 * et les affiche, même lorsque le SI-RH n'est pas ouvert.
 */

self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (event) => event.waitUntil(self.clients.claim()));

self.addEventListener('push', (event) => {
    let donnees = {};
    try {
        donnees = event.data ? event.data.json() : {};
    } catch (e) {
        donnees = { body: event.data ? event.data.text() : '' };
    }

    const titre = donnees.title || 'SI-RH — YAKO AFRICA';
    const options = {
        body: donnees.body || '',
        icon: donnees.icon,
        badge: donnees.badge,
        image: donnees.image,
        tag: donnees.tag,
        lang: 'fr',
        data: { url: donnees.url || '/' },
    };

    event.waitUntil(self.registration.showNotification(titre, options));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const url = (event.notification.data && event.notification.data.url) || '/';

    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((fenetres) => {
            for (const fenetre of fenetres) {
                if (fenetre.url === url && 'focus' in fenetre) {
                    return fenetre.focus();
                }
            }
            return self.clients.openWindow(url);
        })
    );
});
