<section class="bg-white shadow-lg rounded-2xl p-8 border border-gray-200">

    {{-- Header --}}
    <header class="mb-6">
        <h2 class="text-2xl font-semibold text-gray-900">
            {{ __('Informasi Profil') }}
        </h2>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
            {{ __("Perbarui informasi profil akun dan alamat email Anda.") }}
        </p>
    </header>

    {{-- Form resend verification --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- Main Form --}}
    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        {{-- Name --}}
        <div class="space-y-2">
            <label for="name" class="text-sm font-medium text-gray-700">Nama</label>
            <input 
                id="name"
                name="name"
                type="text"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                value="{{ old('name', $user->name) }}"
                required autofocus autocomplete="name"
            >
            <x-input-error :messages="$errors->get('name')" class="text-sm text-red-600" />
        </div>

        {{-- Email --}}
        <div class="space-y-2">
            <label for="email" class="text-sm font-medium text-gray-700">Email</label>
            <input 
                id="email"
                name="email"
                type="email"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                value="{{ old('email', $user->email) }}"
                required autocomplete="username"
            >
            <x-input-error :messages="$errors->get('email')" class="text-sm text-red-600" />

            {{-- Email Verification --}}
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 bg-yellow-50 border border-yellow-200 p-3 rounded-lg">
                    <p class="text-sm text-gray-800 leading-relaxed">
                        {{ __('Your email address is unverified.') }}
                        <button 
                            form="send-verification" 
                            class="text-indigo-600 underline hover:text-indigo-800 transition font-medium"
                        >
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Save Button --}}
        <div class="flex items-center gap-4">
            <button 
                class="px-6 py-2.5 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-700 transition"
            >
                {{ __('Simpan') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>

    </form>
</section>
