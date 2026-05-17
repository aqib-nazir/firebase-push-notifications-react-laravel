# Firebase Cloud Push Notification (FCM) — React + Laravel

A full-stack implementation of **Firebase Cloud Messaging (FCM)** using a React frontend and a Laravel backend to send push notifications to web users based on device tokens.

---

## 📌 Description

This project demonstrates how to implement **Firebase Cloud Messaging (FCM)** with:

- A **React (Vite)** frontend that generates and manages FCM tokens
- A **Laravel 13** backend that stores tokens and sends notifications
- Device-based notification targeting (single & multiple users)

---

## 🔔 How FCM Works

1. Frontend initializes Firebase using project credentials
2. Browser generates a unique **FCM token**
3. Token is sent to Laravel backend and stored in database against:
   - User ID
   - Device type (web/mobile)
4. Backend uses Firebase Admin SDK to send notifications
5. Firebase delivers push notification to targeted device(s)

---

## 🔥 Firebase Setup (Create Account & Project)

1. Go to Firebase Console:  
   https://firebase.google.com

2. Click **“Add Project”**

3. Enter project name and continue

4. Enable:
   - Google Analytics (optional)
   - Cloud Messaging

5. Go to:
   - Project Settings → General
   - Copy Firebase config keys

6. Go to:
   - Project Settings → Cloud Messaging
   - Generate **Web Push certificates (VAPID key)**

---

## ⚙️ Frontend Setup (React + Vite)

Frontend uses:

- :contentReference[oaicite:0]{index=0} https://react.dev
- :contentReference[oaicite:1]{index=1} https://vitejs.dev

### 📁 Install Dependencies

```bash
cd frontend-react
```

```bash
npm install
```

```bash
npm run dev
```

```bash
VITE_FIREBASE_VAPID_KEY=
VITE_FIREBASE_API_KEY=
VITE_FIREBASE_AUTH_DOMAIN=
VITE_FIREBASE_PROJECT_ID=
VITE_FIREBASE_STORAGE_BUCKET=
VITE_FIREBASE_MESSAGING_SENDER_ID=
VITE_FIREBASE_APP_ID=
```

# Important Frontend Files

## 1. `firebase.ts`

Handles Firebase initialization.

---

## 2. `public/firebase-messaging-sw.js`

⚠️ Must be `.js` file (not TypeScript)

Update config manually (DO NOT use env here):

```js
const firebaseConfig = {
  apiKey: "",
  authDomain: "",
  projectId: "",
  storageBucket: "",
  messagingSenderId: "",
  appId: "",
};
```

## 3. `src/hooks/useFcmToken.tsx`

Custom hook responsible for:

- Requesting notification permission
- Generating FCM token
- Sending token to backend

# 🖥 Backend Setup (Laravel)

Backend uses:

- Laravel https://laravel.com
- Firebase https://firebase.google.com
- PHP 8.3
- Laravel 13
- Package: kreait/laravel-firebase v7.2
  https://github.com/kreait/laravel-firebase

  # 📁 Install Backend

```bash
cd backend
composer install
php artisan migrate
php artisan serve
```

# 🔐 Firebase Credentials (Backend)

Place Firebase service credentials here:

```bash
storage/app/firebase/firebase_credentials.json
```

# 📡 API Routes

## 📌 Store FCM Token

```php
Route::post('/fcm/token', [FcmController::class, 'store']);
```

## Stores:

- User ID
- Device token
- Device type

## 📌 Send Notification

```php
Route::post('/notifications/send', [FcmController::class, 'send']);
```

## Supports:

- Single user notification
- Multiple users notification
- Bulk token-based sending

# 📬 Notification Service

Use:

`FirebaseNotificationService`

### You can:

- Send to single token
- Send to multiple tokens
- Send topic-based messages (if enabled)

# 🚀 Setup Instructions

## 1. Clone Repository

```bash
git clone https://github.com/aqib-nazir/firebase-push-notifications-react-laravel.git
```

2. Frontend Setup
   cd frontend-react
   npm install
   npm run dev

3. Backend Setup
   cd backend
   composer install
   php artisan migrate
   php artisan serve

# 🧱 Tech Stack

## Backend

- Laravel 13
- PHP 8.3
- kreait/laravel-firebase 7.2

## Frontend

- React 19
- Vite
- shadcn/ui

# 📌 Summary

This project provides a complete setup for integrating Firebase Cloud Messaging with:

- Secure token generation
- Database storage per user/device
- Laravel-based notification dispatch system
- React-based frontend push notification handling

# 📎 Notes

- Always keep Firebase credentials secure
- Do not expose service account JSON in frontend
- Ensure service worker file uses correct `.js` format
- Tokens may refresh periodically — handle updates in frontend hook
