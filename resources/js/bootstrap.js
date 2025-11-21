import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Ініціалізація Echo з Pusher
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Глобальний Pusher для Echo
window.Pusher = Pusher;

// Ініціалізація Echo
const echoConfig = {
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY || 'local',
    wsHost: import.meta.env.VITE_PUSHER_HOST || '127.0.0.1',
    wsPort: import.meta.env.VITE_PUSHER_PORT || 6001,
    wssPort: import.meta.env.VITE_PUSHER_PORT || 6001,
    forceTLS: false,
    enabledTransports: ['ws', 'wss'],
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER || 'mt1',
    disableStats: true,
};

console.log('Echo config:', echoConfig);

window.Echo = new Echo(echoConfig);
console.log('Echo initialized successfully');