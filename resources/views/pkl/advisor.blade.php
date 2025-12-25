<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-900">
                Pilih Dosen Pembimbing
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Flash Message --}}
            @if(session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 shadow-sm">
                    @foreach(session('status') as $msg)
                        <p class="text-sm leading-relaxed">{{ $msg }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Main Card --}}
            <div class="bg-white shadow-lg rounded-2xl p-10 border border-gray-200">
                <h3 class="text-xl font-semibold text-gray-800 mb-6">
                    Form Pemilihan Dosen Pembimbing
                </h3>

                <form method="POST" action="{{ route('advisor.select') }}" class="space-y-6">
                    @csrf

                    {{-- Judul Proposal --}}
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">
                            Judul Proposal
                        </label>
                        <input 
                            name="title" 
                            value="{{ old('title', optional($student->proposal)->title) }}"
                            class="mt-1 w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-indigo-600 focus:border-indigo-600 transition"
                            required
                        >
                        @error('title')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Pilih Dosen --}}
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">
                            Dosen Pembimbing
                        </label>
                        <select 
                            name="advisor_id"
                            class="mt-1 w-full border-gray-300 rounded-lg p-3 shadow-sm bg-white focus:ring-indigo-600 focus:border-indigo-600 transition"
                            required
                        >
                            <option value="">— Pilih Dosen Pembimbing —</option>
                            @foreach($advisors as $advisor)
                                <option value="{{ $advisor->id }}" 
                                    @selected(optional($student->proposal)->advisor_id === $advisor->id)
                                >
                                    {{ $advisor->name }} — {{ $advisor->department }}
                                </option>
                            @endforeach
                        </select>
                        @error('advisor_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center gap-4 pt-2">
                        <button 
                            type="submit"
                            class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-700 transition"
                        >
                            Simpan Dosen
                        </button>

                        <a href="{{ route('dashboard') }}" 
                           class="text-sm text-gray-600 underline hover:text-gray-800 transition">
                            Kembali ke Data Akademik
                        </a>
                    </div>
                </form>
            </div>

            {{-- Status Info --}}
            @if(optional($student->proposal)->advisor_id)
                <div class="bg-indigo-50 border border-indigo-200 text-indigo-800 p-5 rounded-xl shadow-sm">
                    <p class="font-medium">Dosen pembimbing telah dipilih.</p>
                    <p class="text-sm mt-1">
                        Lanjut untuk upload proposal → 
                        <a href="{{ route('proposal.form') }}" class="underline font-semibold text-indigo-700">
                            Klik di sini
                        </a>
                    </p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
