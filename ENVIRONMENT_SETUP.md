# Environment Setup: Real-time Notifications and Payments

## ✅ Prerequisites
- PHP and Composer installed
- Node.js and npm installed
- Pusher account for real-time notifications

## 📦 Required Packages
```bash
composer require pusher/pusher-php-server
```

## 🔌 Broadcasting (.env)
Add the following to your `.env` file:
```env
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=your_pusher_app_id
PUSHER_APP_KEY=your_pusher_app_key
PUSHER_APP_SECRET=your_pusher_app_secret
PUSHER_APP_CLUSTER=mt1
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
```

<!-- Stripe integration removed -->

## ▶️ Setup Steps
1. Create a Pusher app
2. Copy credentials into `.env`
3. Install PHP dependencies: `composer install`
4. Install JS dependencies: `npm install`
5. Run migrations: `php artisan migrate`
6. Build assets: `npm run dev` (or `npm run build`)

## 🧪 Testing
No payment gateway required.

## 🛠️ Troubleshooting
- Ensure BroadcastServiceProvider is enabled and Pusher keys are correct
- Verify `.env` values are loaded: `php artisan config:clear`
- Check browser console for JS errors and `storage/logs/laravel.log` for backend errors

## 🔒 Notes
- Use live keys only in production environments
- Keep all secrets out of version control
