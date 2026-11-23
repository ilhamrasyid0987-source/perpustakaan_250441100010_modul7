@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Daftar Buku Perpustakaan</h2>
                    <p class="text-sm text-gray-600">Berikut adalah daftar koleksi buku yang tersedia di perpustakaan.</p>
                </div>
                <div class="flex items-center space-x-3">
                    @can('kelola-buku')
                        <a href="{{ route('buku.create') }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-xs font-semibold shadow-sm transition">
                            + Tambah Buku
                        </a>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                            Akses Pengelola Buku
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                            Mode Siswa / Pembaca
                        </span>
                    @endcan
                </div>
            </div>

            <div id="form-message" class="hidden mb-4 p-4 rounded-md" aria-live="polite"></div>

            <div class="grid grid-cols-1 @can('kelola-buku') lg:grid-cols-3 @endcan gap-6">
                @can('kelola-buku')
                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                        <h3 id="form-title" class="text-lg font-bold text-gray-800 mb-4">Tambah Buku</h3>

                        <form id="book-form" class="space-y-4">
                            <input type="hidden" id="book-id" name="book_id" value="">

                            <div>
                                <label for="kategori_id" class="block text-sm font-medium text-gray-700">Kategori</label>
                                <select id="kategori_id" name="kategori_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">Pilih kategori</option>
                                    @foreach (\App\Models\Kategori::all() as $kategori)
                                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="judul" class="block text-sm font-medium text-gray-700">Judul</label>
                                <input id="judul" name="judul" type="text" required placeholder="Masukkan judul buku" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>

                            <div>
                                <label for="penulis" class="block text-sm font-medium text-gray-700">Penulis</label>
                                <input id="penulis" name="penulis" type="text" required placeholder="Masukkan nama penulis" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>

                            <div>
                                <label for="tahun_terbit" class="block text-sm font-medium text-gray-700">Tahun Terbit</label>
                                <input id="tahun_terbit" name="tahun_terbit" type="number" min="1900" max="{{ date('Y') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>

                            <div class="flex items-center space-x-2 pt-2">
                                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700" id="submit-button">Simpan Buku</button>
                                <button type="button" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md text-sm font-semibold hover:bg-gray-400" id="cancel-edit" hidden>Batal</button>
                            </div>
                        </form>
                    </div>
                @endcan

                <div class="@can('kelola-buku') lg:col-span-2 @endcan">
                    <div class="overflow-x-auto border border-gray-200 rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penulis</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="book-table-body" class="bg-white divide-y divide-gray-200">
                                @forelse ($buku as $item)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ is_object($item) ? ($item->kategori->nama ?? 'Tanpa Kategori') : ($item['kategori'] ?? 'Tanpa Kategori') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                            {{ is_object($item) ? $item->judul : ($item['judul'] ?? '-') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ is_object($item) ? $item->penulis : ($item['penulis'] ?? '-') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ is_object($item) ? $item->tahun_terbit : ($item['tahun'] ?? $item['tahun_terbit'] ?? '-') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-center">
                                            <div class="flex justify-center items-center space-x-2">
                                                <a href="{{ route('buku.show', is_object($item) ? $item->id : $item['id']) }}" class="text-blue-600 hover:text-blue-900 font-medium text-xs bg-blue-50 px-2 py-1 rounded">
                                                    Detail
                                                </a>
                                                @can('kelola-buku')
                                                    <a href="{{ route('buku.edit', is_object($item) ? $item->id : $item['id']) }}" class="text-yellow-600 hover:text-yellow-900 font-medium text-xs bg-yellow-50 px-2 py-1 rounded">
                                                        Ubah
                                                    </a>
                                                    <form method="POST" action="{{ route('buku.destroy', is_object($item) ? $item->id : $item['id']) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900 font-medium text-xs bg-red-50 px-2 py-1 rounded">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-row">
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                            <h4 class="font-bold text-gray-700">Belum Ada Buku</h4>
                                            <p class="text-xs">Daftar buku akan tampil di sini setelah data buku ditambahkan.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    const form = document.getElementById('book-form');
    const formMessage = document.getElementById('form-message');
    const formTitle = document.getElementById('form-title');
    const submitButton = document.getElementById('submit-button');
    const cancelEditButton = document.getElementById('cancel-edit');
    const tableBody = document.getElementById('book-table-body');
    const bookIdInput = document.getElementById('book-id');

    const apiUrl = '/api/buku';
    const canManageBooks = @json(auth()->user()->can('kelola-buku'));

    function showMessage(message, type = 'error') {
        if (!formMessage) return;
        if (!message) {
            formMessage.className = 'hidden';
            formMessage.textContent = '';
            return;
        }
        formMessage.textContent = message;
        formMessage.className = type === 'success' 
            ? 'mb-4 p-4 rounded-md bg-green-100 border border-green-400 text-green-700' 
            : 'mb-4 p-4 rounded-md bg-red-100 border border-red-400 text-red-700';
    }

    function resetForm() {
        if (!form) return;
        form.reset();
        bookIdInput.value = '';
        if (formTitle) formTitle.textContent = 'Tambah Buku';
        if (submitButton) submitButton.textContent = 'Simpan Buku';
        if (cancelEditButton) cancelEditButton.hidden = true;
    }

    function renderBooks(books) {
        if (!Array.isArray(books) || books.length === 0) {
            tableBody.innerHTML = `
                <tr id="empty-row">
                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                        <h4 class="font-bold text-gray-700">Belum Ada Buku</h4>
                        <p class="text-xs">Daftar buku akan tampil di sini setelah data buku ditambahkan.</p>
                    </td>
                </tr>
            `;
            return;
        }

        tableBody.innerHTML = books.map((book) => {
            const kategoriNama = typeof book.kategori === 'object' && book.kategori !== null 
                ? book.kategori.nama 
                : (book.kategori ?? 'Tanpa Kategori');
            const judul = book.judul ?? book.judul_buku ?? '-';
            const penulis = book.penulis ?? book.nama_penulis ?? '-';
            const tahun = book.tahun_terbit ?? book.tahun ?? '-';

            let actionHtml = `<a href="/buku/${book.id}" class="text-blue-600 hover:text-blue-900 font-medium text-xs bg-blue-50 px-2 py-1 rounded">Detail</a>`;
            if (canManageBooks) {
                actionHtml += `
                    <button type="button" class="btn-edit text-yellow-600 hover:text-yellow-900 font-medium text-xs bg-yellow-50 px-2 py-1 rounded ml-1" data-id="${book.id}">Ubah</button>
                    <button type="button" class="btn-delete text-red-600 hover:text-red-900 font-medium text-xs bg-red-50 px-2 py-1 rounded ml-1" data-id="${book.id}">Hapus</button>
                `;
            }

            return `
                <tr>
                    <td class="px-4 py-3 text-sm text-gray-600">${kategoriNama}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">${judul}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">${penulis}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">${tahun}</td>
                    <td class="px-4 py-3 text-sm text-center">
                        <div class="flex justify-center items-center space-x-1">
                            ${actionHtml}
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        bindTableActions();
    }

    function bindTableActions() {
        if (!canManageBooks) return;

        document.querySelectorAll('.btn-edit').forEach((button) => {
            button.addEventListener('click', async () => {
                const id = button.dataset.id;
                try {
                    const response = await fetch(`${apiUrl}/${id}`);
                    if (!response.ok) throw new Error('Gagal mengambil data buku.');

                    const result = await response.json();
                    const book = result.data;

                    document.getElementById('kategori_id').value = book.kategori_id;
                    document.getElementById('judul').value = book.judul ?? book.judul_buku;
                    document.getElementById('penulis').value = book.penulis ?? book.nama_penulis;
                    document.getElementById('tahun_terbit').value = book.tahun_terbit ?? book.tahun;
                    bookIdInput.value = book.id;
                    formTitle.textContent = 'Ubah Buku';
                    submitButton.textContent = 'Simpan Perubahan';
                    cancelEditButton.hidden = false;
                    showMessage('', 'success');
                } catch (error) {
                    showMessage(error.message || 'Gagal memuat data buku.', 'error');
                }
            });
        });

        document.querySelectorAll('.btn-delete').forEach((button) => {
            button.addEventListener('click', async () => {
                const id = button.dataset.id;
                const title = button.closest('tr')?.children[1]?.textContent.trim() || 'buku ini';

                if (!window.confirm(`Apakah Anda yakin ingin menghapus buku "${title}"?`)) {
                    return;
                }

                try {
                    const response = await fetch(`${apiUrl}/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        },
                    });

                    const result = await response.json().catch(() => ({}));
                    if (!response.ok) throw new Error(result.message || 'Gagal menghapus buku.');

                    showMessage('Buku berhasil dihapus.', 'success');
                    await fetchBooks();
                } catch (error) {
                    showMessage(error.message || 'Gagal menghapus buku.', 'error');
                }
            });
        });
    }

    async function fetchBooks() {
        try {
            const response = await fetch(apiUrl, {
                headers: { 'Accept': 'application/json' },
            });
            if (!response.ok) return;

            const result = await response.json();
            renderBooks(result.data ?? []);
        } catch (error) {
            // Keep server-rendered content if API fetch fails
        }
    }

    if (form && canManageBooks) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const payload = {
                kategori_id: Number(document.getElementById('kategori_id').value),
                judul: document.getElementById('judul').value,
                penulis: document.getElementById('penulis').value,
                tahun_terbit: Number(document.getElementById('tahun_terbit').value),
            };

            const isEditing = Boolean(bookIdInput.value);
            const url = isEditing ? `${apiUrl}/${bookIdInput.value}` : apiUrl;
            const method = isEditing ? 'PUT' : 'POST';

            try {
                const response = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                    body: JSON.stringify(payload),
                });

                const result = await response.json().catch(() => ({}));

                if (!response.ok) {
                    const validationErrors = result.errors ?? {};
                    const errorMessage = Object.values(validationErrors).flat().join(' ')
                        || result.message
                        || 'Terjadi kesalahan saat menyimpan data buku.';
                    throw new Error(errorMessage);
                }

                showMessage(
                    isEditing ? 'Data buku berhasil diperbarui.' : 'Buku baru berhasil ditambahkan.',
                    'success'
                );

                resetForm();
                await fetchBooks();
            } catch (error) {
                showMessage(error.message || 'Terjadi kesalahan saat menyimpan data buku.', 'error');
            }
        });

        if (cancelEditButton) {
            cancelEditButton.addEventListener('click', () => {
                resetForm();
                showMessage('', 'success');
            });
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        bindTableActions();
    });
</script>
@endsection
