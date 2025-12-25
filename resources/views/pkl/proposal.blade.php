<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900">
            Upload Proposal
        </h2>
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

            {{-- Upload Card --}}
            <div class="bg-white shadow-lg rounded-2xl p-10 border border-gray-200 space-y-6">

                <h3 class="text-xl font-semibold text-gray-800">
                    Form Upload Proposal
                </h3>

                <form 
                    method="POST" 
                    action="{{ route('proposal.upload') }}" 
                    enctype="multipart/form-data" 
                    class="space-y-6"
                >
                    @csrf

                    {{-- File Input --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">
                            File Proposal
                        </label>

                        {{-- Drag & Drop Style --}}
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 bg-gray-50 hover:border-indigo-500 transition">
                            <input 
                                type="file" 
                                name="proposal_file" 
                                accept=".pdf,.doc,.docx"
                                class="w-full text-sm text-gray-700"
                                required
                            >
                            <p class="text-xs text-gray-500 mt-2">
                                Format diperbolehkan: <span class="font-semibold">PDF, DOC, DOCX</span> — maksimum <span class="font-semibold">2MB</span>.
                            </p>
                        </div>

                        @error('proposal_file')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center gap-4">
                        <button 
                            type="submit"
                            class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-700 transition"
                        >
                            Upload Proposal
                        </button>

                        <a 
                            href="{{ route('advisor.form') }}"
                            class="text-sm text-gray-600 underline hover:text-gray-800 transition"
                        >
                            Ubah dosen / judul proposal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
