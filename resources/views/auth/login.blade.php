<x-guest-layout>

<style>
    body {
        background: linear-gradient(135deg, #0f172a, #1e293b);
    }

    .login-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-card {
        width: 100%;
        max-width: 420px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        padding: 30px;
    }

    .title {
        text-align: center;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #111827;
    }

    .subtitle {
        text-align: center;
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 25px;
    }

    input {
        border-radius: 10px !important;
        border: 1px solid #e5e7eb !important;
        padding: 10px 12px !important;
        font-size: 14px;
    }

    input:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15) !important;
    }

    .login-btn {
        background: #2563eb;
        color: white;
        padding: 10px 14px;
        border-radius: 10px;
        font-weight: 600;
        width: 100%;
        transition: 0.2s;
    }

    .login-btn:hover {
        background: #1d4ed8;
    }

    .helper {
        font-size: 12px;
        color: #6b7280;
    }
</style>

<div class="login-wrapper">

    <div class="login-card">

        <!-- TITLE -->
        <div class="title">
         LOGIN
        </div>

        <div class="subtitle">
            Masuk untuk mengelola leads & deals
        </div>

        <!-- SESSION STATUS -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- ERRORS -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- EMAIL -->
            <div class="mb-4">
                <x-label for="email" :value="__('Email')" />
                <x-input id="email"
                         class="block mt-1 w-full"
                         type="email"
                         name="email"
                         :value="old('email')"
                         required autofocus />
            </div>

            <!-- PASSWORD -->
            <div class="mb-4">
                <x-label for="password" :value="__('Password')" />
                <x-input id="password"
                         class="block mt-1 w-full"
                         type="password"
                         name="password"
                         required />
            </div>

            <div class="block mb-4">
                <label class="inline-flex items-center">
                    <input type="checkbox"
                           name="remember"
                           class="rounded border-gray-300 text-indigo-600">
                    <span class="ml-2 helper">Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="login-btn">
                Login
            </button>

            

        </form>

    </div>

</div>

</x-guest-layout>