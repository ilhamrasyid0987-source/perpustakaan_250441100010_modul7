<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if($isSiswa)
                {{ __('Ajukan Peminjaman Buku') }}
            @else
                {{ __('Catat Peminjaman Buku Baru') }}
            @endif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('peminjaman.store') }}">
                        @csrf

                        @if($isSiswa)
                            <div class="mb-4">
                                <x-input-label :value="__('Peminjam (Siswa)')" />
                                <x-text-input class="block mt-1 w-full bg-gray-100" type="text" :value="$anggota->nama . ' (' . $anggota->email . ')'" disabled />
                                <p class="text-xs text-gray-500 mt-1">Data peminjam otomatis terhubung dengan akun login Anda.</p>
                            </div>
                        @else
                            <div class="mb-4">
                                <x-input-label for="anggota_id" :value="__('Pilih Anggota / Siswa')" />
                                <select id="anggota_id" name="anggota_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">-- Pilih Anggota --</option>
                                    @foreach($anggotas as $agt)
                                        <option value="{{ $agt->id }}" {{ old('anggota_id') == $agt->id ? 'selected' : '' }}>
                                            {{ $agt->nama }} ({{ $agt->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="mb-4">
                            <x-input-label for="buku_id" :value="__('Pilih Buku')" />
                            <select id="buku_id" name="buku_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach($buku as $b)
                                    <option value="{{ $b->id }}" {{ (old('buku_id') == $b->id || (isset($selectedBukuId) && $selectedBukuId == $b->id)) ? 'selected' : '' }}>
                                        {{ $b->judul }} - {{ $b->penulis }} ({{ $b->kategori->nama ?? 'Tanpa Kategori' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <x-input-label for="tanggal_pinjam" :value="__('Tanggal Pinjam')" />
                            <x-text-input id="tanggal_pinjam" class="block mt-1 w-full" type="date" name="tanggal_pinjam" :value="old('tanggal_pinjam', date('Y-m-d'))" required />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('peminjaman.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
                                Batal
                            </a>
                            <x-primary-button>
                                @if($isSiswa)
                                    {{ __('Kirim Pengajuan') }}
                                @else
                                    {{ __('Simpan Peminjaman') }}
                                @endif
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
