import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/admin-approval.css',
                'resources/css/admin-dashboard.css',
                'resources/css/admin-sidebar.css',
                'resources/css/admin_report_profile.css',
                'resources/css/admin_user_management.css',
                'resources/css/booking-heading.css',
                'resources/css/booking-main.css',
                'resources/css/button-component.css',
                'resources/css/calendar-main.css',
                'resources/css/client-booking.css',
                'resources/css/client-home-modals.css',
                'resources/css/clients-main.css',
                'resources/css/profile-modals.css',
                'resources/css/client-home.css',
                'resources/css/client-main.css',
                'resources/css/client-message-nav.css',
                'resources/css/client-message.css',
                'resources/css/client-nav.css',
                'resources/css/client-profile.css',
                'resources/css/client-services.css',
                'resources/css/dashboard-head.css',
                'resources/css/dashboard-main.css',
                'resources/css/landing-page-nav.css',
                'resources/css/landing-page.css',
                'resources/css/messages-main.css',
                'resources/css/modal.css',
                'resources/css/profile-main.css',
                'resources/css/worker-sidebar.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
