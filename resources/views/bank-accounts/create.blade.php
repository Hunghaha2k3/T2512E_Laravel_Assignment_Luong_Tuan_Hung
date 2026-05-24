<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>Thêm tài khoản ngân hàng</title>
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 flex items-center justify-center p-6">
        <div class="w-full max-w-3xl bg-white shadow-2xl rounded-3xl overflow-hidden ring-1 ring-slate-200">
            <div class="grid lg:grid-cols-[1.2fr_1fr] gap-0">
                <section class="p-10 lg:p-14 bg-gradient-to-br from-sky-600 via-cyan-500 to-teal-500 text-white">
                    <div class="space-y-4">
                        <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-medium text-white/90">
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-300"></span>
                            Trang quản lý tài khoản
                        </p>
                        <h1 class="text-3xl font-semibold tracking-tight">Thêm mới tài khoản</h1>
                        <p class="text-slate-100/85 leading-7">Nhập đầy đủ thông tin để tạo tài khoản ngân hàng mới. Các trường bắt buộc phải có Họ tên, Số tài khoản, Email và Số điện thoại.</p>
                        <div class="mt-8 rounded-3xl bg-white/10 p-5 ring-1 ring-white/15 backdrop-blur">
                            <p class="text-sm text-slate-100/85">Lưu ý:</p>
                            <ul class="mt-3 space-y-2 text-sm text-slate-100/80">
                                <li>• Số tài khoản phải là 10 chữ số và duy nhất.</li>
                                <li>• Email đúng định dạng và không trùng lặp.</li>
                                <li>• Số dư có thể để trống, nếu nhập phải lớn hơn hoặc bằng 0.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <main class="p-10 lg:p-14 bg-white">
                    @if(session('success'))
                        <div id="toast-success" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 shadow-sm">
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5 h-3.5 w-3.5 rounded-full bg-emerald-500"></div>
                                <div>
                                    <p class="font-semibold">Thành công</p>
                                    <p class="text-sm leading-6">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('bank-accounts.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div>
                            <label for="full_name" class="block text-sm font-medium text-slate-700">Họ tên</label>
                            <input
                                id="full_name"
                                name="full_name"
                                type="text"
                                value="{{ old('full_name') }}"
                                required
                                class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100"
                            />
                            @error('full_name')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="account_number" class="block text-sm font-medium text-slate-700">Số tài khoản</label>
                            <input
                                id="account_number"
                                name="account_number"
                                type="text"
                                inputmode="numeric"
                                pattern="\d{10}"
                                value="{{ old('account_number') }}"
                                required
                                class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100"
                            />
                            @error('account_number')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100"
                            />
                            @error('email')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-slate-700">Số điện thoại</label>
                            <input
                                id="phone"
                                name="phone"
                                type="text"
                                value="{{ old('phone') }}"
                                required
                                class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100"
                            />
                            @error('phone')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="balance" class="block text-sm font-medium text-slate-700">Số dư (VNĐ)</label>
                            <input
                                id="balance"
                                name="balance"
                                type="number"
                                min="0"
                                step="0.01"
                                value="{{ old('balance') }}"
                                class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm transition focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100"
                            />
                            @error('balance')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/10 transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-400">
                            Lưu tài khoản
                        </button>
                    </form>
                </main>
            </div>
        </div>

        <script type="module">
            import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
            import { getMessaging, getToken, onMessage } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-messaging.js";
            import Toastify from 'https://cdn.jsdelivr.net/npm/toastify-js/+esm'

            // Register service worker served from site root
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/firebase-messaging-sw.js')
                    .then(reg => console.log('Service Worker registered:', reg))
                    .catch(err => console.warn('SW registration failed:', err));
            }

            // Firebase Config
            const firebaseConfig = {
                apiKey: "AIzaSyCoYDR-UC7t9Vj99Gg8S78dSydhEp_T4ok",
                authDomain: "bank-account-a548c.firebaseapp.com",
                projectId: "bank-account-a548c",
                storageBucket: "bank-account-a548c.firebasestorage.app",
                messagingSenderId: "32827902927",
                appId: "1:32827902927:web:1ff48054182eef7702a0ba",
                measurementId: "G-Q1VP7TPC63"
            };

            const app = initializeApp(firebaseConfig);
            const messaging = getMessaging(app);

            // Request permission and get FCM token (VAPID public key provided in your request)
            async function requestPermissionAndGetToken() {
                try {
                    const permission = await Notification.requestPermission();
                    if (permission !== 'granted') {
                        console.warn('Notification permission not granted');
                        return;
                    }

                    const vapidKey = 'BDI-l9GFNrX8KKXqt157MvgPGFE39FIxOBV1Eu3E0ELfeuQbouef0B9JDBj0hoK_efy1qpFfuMEtoX2FGxqpLsI';
                    const token = await getToken(messaging, { vapidKey });
                    console.log('FCM token:', token);

                    // Send the token to your server to save for sending notifications later
                    await fetch('/api/fcm-token', { 
                        method: 'POST', 
                        headers: { 
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        }, 
                        body: JSON.stringify({ token }) 
                    });
                } catch (e) {
                    console.error('Error getting FCM token', e);
                }
            }

            requestPermissionAndGetToken();

            // Handle foreground messages and show Toastify
            onMessage(messaging, (payload) => {
                console.log('Message received (foreground):', payload);
                const title = payload.notification?.title || 'Thông báo';
                const body = payload.notification?.body || '';
                Toastify({
                    text: `${title}: ${body}`,
                    duration: 5000,
                    gravity: "top",
                    position: "right",
                    style: { background: "linear-gradient(to right, #00b09b, #96c93d)" }
                }).showToast();
            });

            // Also show server-side success using Toastify and remove the original element
            const toastEl = document.getElementById('toast-success');
            if (toastEl) {
                const text = toastEl.querySelector('p + p') ? toastEl.querySelector('p + p').innerText : toastEl.innerText;
                Toastify({
                    text: text.trim(),
                    duration: 3500,
                    gravity: 'top',
                    position: 'right',
                    style: { background: 'linear-gradient(to right, #10b981, #059669)' }
                }).showToast();
                // fade out original box
                setTimeout(() => { toastEl.classList.add('opacity-0'); }, 3500);
            }
        </script>
    </body>
</html>
