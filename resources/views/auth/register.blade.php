<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register PKL-STI</title>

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
        height: 520px;
        background: white;
        border-radius: 12px;
        display: flex;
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

    input[type=text],
    input[type=email],
    input[type=password] {
        padding: 12px !important;
        width: 100% !important;
        border-radius: 10px !important;
        border: 1px solid #ddd !important;
        background: #e9f0ff !important;
        outline: none !important;
    }

    label span {
        color: black !important;
        font-weight: bold;
    }

    /* Tombol Breeze override */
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

    /* Tombol kembali ke login */
    .btn-blue {
        text-align: center;
        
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

</style>
</head>

<body>

<div class="container-login">

    <div class="login-left">

        <form method="POST" action="{{ route('register') }}" style="width:100%;">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" class="block mt-1 w-full"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full"
                    type="password"
                    name="password"
                    required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full"
                    type="password"
                    name="password_confirmation"
                    required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <!-- Buttons -->
            <div class="actions-area">

                <!-- Tombol Register -->
                <x-primary-button>
                    {{ __('Register') }}
                </x-primary-button>

                <!-- Tombol kembali ke login -->
                <a href="{{ route('login') }}" class="btn-blue">
                    Sudah punya akun? Login
                </a>

            </div>

        </form>

    </div>

    <div class="login-right">
        SIGN IN <br> AKUN <br> PKL-STI
    </div>

</div>

</body>
</html>
