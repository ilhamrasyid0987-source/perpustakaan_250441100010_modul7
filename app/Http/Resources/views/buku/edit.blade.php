
@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3 class="mb-4">Edit Data Buku</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('buku.update', $buku->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul', $buku->judul) }}"
                           required>
                    @error('judul')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text"
                           name="penulis"
                           class="form-control"
                           value="{{ old('penulis', $buku->penulis) }}"
                           required>
                    @error('penulis')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number"
                           name="tahun_terbit"
                           class="form-control"
                           value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                           required>
                    @error('tahun_terbit')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori Buku</label>

                    <select name="kategori_id"
                            class="form-select"
                            required>

                        <option value="">-- Pilih Kategori --</option>

                        @foreach($kategori as $item)
                            <option value="{{ $item->id }}"
                                {{ old('kategori_id', $buku->kategori_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }}
                            </option>
                        @endforeach

                    </select>

                    @error('kategori_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('buku.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
