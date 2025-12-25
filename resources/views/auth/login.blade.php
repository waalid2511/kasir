<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login PKL-STI</title>

<style>
    body {
        margin: 0;
        padding: 0;
        background: linear-gradient(45deg, #1e5799, #2573ce, #122f7a);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: Arial, sans-serif;
    }

    .container-login {
        width: 900px;
        height: 450px;
        background: white;
        border-radius: 12px;
        display: flex;
        flex-direction: row;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .login-left {
        width: 50%;
        padding: 40px 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 18px;
    }

    input[type=email],
    input[type=password] {
        padding: 12px !important;
        width: 100% !important;
        border-radius: 10px !important;
        border: 1px solid #ddd !important;
        background: #e9f0ff !important;
        outline: none !important;
    }

    #remember_me {
        transform: scale(1.15);
    }

    label span {
        
        
    }

    /* Tombol LOGIN Breeze override */
    .inline-flex {
        background: #204b9b !important;
        color: white !important;
        padding: 12px 20px !important;
        border-radius: 12px !important;
        font-weight: bold !important;
        width: 100% !important;
        justify-content: center !important;
        display: flex !important;
    }

    /* Tombol DAFTAR */
    .btn-blue {
        background: #204b9b;
        color: white !important;
        padding: 12px 1px;
        border-radius: 12px;
        font-weight: bold;
        width: 100%;
        text-align: center;
        display: block;
        text-decoration: none;
    }

    .login-right {
        width: 50%;
        background: #244999;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        font-weight: bold;
        font-size: 32px;
        padding: 20px;
    }

    .actions-area {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 20px;
        width: 100%;
    }

    .forgot {
        width: 100%;
        text-align: left;
        font-size: 12px;
        margin-bottom: 5px;
        color: #204b9b !important;
    }

</style>
</head>

<body>

<div class="container-login">

    <div class="login-left">

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" style="width:100%;">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required autofocus autocomplete="username" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full"
                    type="password"
                    name="password"
                    required autocomplete="current-password" />
            </div>

            <label>
                <div>
                    <input id="remember_me" type="checkbox" name="remember">
                    <span>Remember</span>
                </div>
            </label>

            <div class="actions-area">

                @if (Route::has('password.request'))
                    <a class="forgot" href="{{ route('password.request') }}">
                        Forgot your password?
                    </a>
                @endif

                <x-primary-button>
                    {{ __('Log in') }}
                </x-primary-button>

                <a href="{{ route('register') }}" class="btn-blue">
                    Sig In
                </a>

            </div>
        </form>

    </div>

    <div class="login-right">
        HALO <br> MAHASISWA <br> PKL-STI
    </div>

</div>

</body>
</html>
