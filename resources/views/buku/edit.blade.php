@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Ubah Koleksi Buku</h2>

            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('buku.update', $buku->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="kategori_id" :value="__('Kategori')" />
                    <select id="kategori_id" name="kategori_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id', $buku->kategori_id) == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="judul" :value="__('Judul Buku')" />
                    <x-text-input id="judul" class="block mt-1 w-full" type="text" name="judul" :value="old('judul', $buku->judul)" required />
                </div>

                <div>
                    <x-input-label for="penulis" :value="__('Penulis')" />
                    <x-text-input id="penulis" class="block mt-1 w-full" type="text" name="penulis" :value="old('penulis', $buku->penulis)" required />
                </div>

                <div>
                    <x-input-label for="tahun_terbit" :value="__('Tahun Terbit')" />
                    <x-text-input id="tahun_terbit" class="block mt-1 w-full" type="number" min="1900" max="{{ date('Y') }}" name="tahun_terbit" :value="old('tahun_terbit', $buku->tahun_terbit)" required />
                </div>

                <div class="flex items-center justify-end space-x-3 pt-4">
                    <a href="{{ route('buku.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
                    <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
