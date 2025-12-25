<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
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

    .container {
        width: 900px;
        height: 430px;
        background: white;
        border-radius: 12px;
        display: flex;               /* HORIZONTAL */
        flex-direction: row;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .login-box {
        width: 50%;
        padding: 40px;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 15px;
    }

    .login-box input {
        padding: 12px;
        width: 100%;
        border-radius: 10px;
        border: 1px solid #ddd;
        outline: none;
    }

    .checkbox-wrap {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    button {
        background: #204b9b;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        font-weight: bold;
    }

    .welcome-box {
        width: 50%;
        background: #244999;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        font-weight: bold;
        font-size: 28px;
        padding: 20px;
    }
</style>

</head>
<body>

<div class="container">
    <div class="login-box">
        <input type="text" placeholder="username">
        <input type="password" placeholder="password">

        <div class="checkbox-wrap">
            <input type="checkbox">
            <label>Remember me</label>
        </div>

        <button>LOGIN
        </button>
        <button>SIGN UP</button>
    </div>

    <div class="welcome-box">
        HALO <br> MAHASISWA <br> PKL-STI
    </div>
</div>

</body>
</html>

<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Data Akademik</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('status'))
                <div class="bg-green-100 border border-green-200 text-green-800 rounded p-3 space-y-1">
                    @foreach(session('status') as $msg)
                        <div>{{ $msg }}</div>
                    @endforeach
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg p-6 space-y-4">
                <form method="POST" action="{{ route('profile.save') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Semester</label>
                        <input name="semester" value="{{ old('semester', $student->semester) }}" class="mt-1 w-full border rounded p-2" required>
                        @error('semester') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">IPK</label>
                            <input type="number" step="0.01" name="ipk" value="{{ old('ipk', $student->ipk) }}" class="mt-1 w-full border rounded p-2" required>
                            @error('ipk') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">SKS</label>
                            <input type="number" name="sks" value="{{ old('sks', $student->sks) }}" class="mt-1 w-full border rounded p-2" required>
                            @error('sks') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        Simpan & Cek Kelayakan
                    </button>
                </form>
            </div>

            @if($student->status === 'eligible')
                <div class="text-sm text-gray-700">
                    Status: memenuhi syarat. <a href="{{ route('advisor.form') }}" class="text-indigo-600 underline">Lanjut pilih dosen pembimbing</a>.
                </div>
            @elseif($student->status === 'proposal_uploaded')
                <div class="text-sm text-gray-700">
                    Status: proposal sudah diupload. <a href="{{ route('proposal.form') }}" class="text-indigo-600 underline">Lihat / unggah ulang proposal</a>.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

