<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-900">
                Data Akademik Mahasiswa
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Flash Message --}}
            @if(session('status'))
                <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 shadow-sm">
                    @foreach(session('status') as $msg)
                        <p class="text-sm leading-relaxed">{{ $msg }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Main Card --}}
            <div class="bg-white shadow-lg rounded-2xl p-10 border border-gray-200">
                <h3 class="text-xl font-semibold text-gray-800 mb-6">
                    Form Pengisian Data Akademik
                </h3>

                <form method="POST" action="{{ route('profile.save') }}" class="space-y-6">
                    @csrf

                    {{-- Semester --}}
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Semester</label>

                        <select 
                            name="semester"
                            class="mt-1 w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-indigo-600 focus:border-indigo-600 transition"
                            required
                        >
                            <option value="">-- Pilih Semester --</option>
                            @for($i = 6; $i <= 13; $i++)
                                <option value="{{ $i }}" 
                                    {{ old('semester', $student->semester) == $i ? 'selected' : '' }}>
                                    Semester {{ $i }}
                                </option>
                            @endfor
                        </select>

                        @error('semester')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- IPK & SKS --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700">IPK</label>
                            <input 
                                type="number" 
                                step="0.01" 
                                name="ipk"
                                value="{{ old('ipk', $student->ipk) }}"
                                class="mt-1 w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-indigo-600 focus:border-indigo-600 transition"
                                required
                            >
                            @error('ipk')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700">SKS</label>
                            <input 
                                type="number" 
                                name="sks"
                                value="{{ old('sks', $student->sks) }}"
                                class="mt-1 w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-indigo-600 focus:border-indigo-600 transition"
                                required
                            >
                            @error('sks')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Submit --}}
                    <button 
                        type="submit"
                        class="w-full py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-700 transition"
                    >
                        Simpan & Cek Kelayakan
                    </button>
                </form>
            </div>

            {{-- Status Card --}}
            <div>
                @if($student->status === 'eligible')
                    <div class="bg-indigo-50 border border-indigo-200 text-indigo-800 p-5 rounded-xl shadow-sm">
                        <p class="font-medium">Status: Memenuhi Syarat</p>
                        <p class="text-sm mt-1">
                            Anda dapat melanjutkan memilih dosen pembimbing → 
                            <a href="{{ route('advisor.form') }}" class="underline font-semibold text-indigo-700">Klik di sini</a>
                        </p>
                    </div>
                @elseif($student->status === 'proposal_uploaded')
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 p-5 rounded-xl shadow-sm">
                        <p class="font-medium">Status: Proposal Telah Diupload</p>
                        <p class="text-sm mt-1">
                            Lihat atau unggah ulang proposal → 
                            <a href="{{ route('proposal.form') }}" class="underline font-semibold text-yellow-700">Klik di sini</a>
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
