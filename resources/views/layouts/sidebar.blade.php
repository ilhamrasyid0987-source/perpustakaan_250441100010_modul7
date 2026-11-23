<div class="sidebar bg-white p-4 border-r border-gray-200">
    <h4 class="font-bold text-gray-800 text-lg mb-4">Perpustakaan Digital</h4>

    <ul class="space-y-2 text-sm">
        {{-- Dashboard --}}
        @if(auth()->user()->hasRole('admin'))
            <li>
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700' }}">
                    📊 Dashboard Admin
                </a>
            </li>
        @elseif(auth()->user()->hasRole('petugas'))
            <li>
                <a href="{{ route('petugas.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('petugas.dashboard') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700' }}">
                    📊 Dashboard Petugas
                </a>
            </li>
        @elseif(auth()->user()->hasRole('siswa'))
            <li>
                <a href="{{ route('siswa.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('siswa.dashboard') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700' }}">
                    📊 Dashboard Siswa
                </a>
            </li>
        @endif

        {{-- Data Buku --}}
        @can('lihat-daftar-buku')
            <li>
                <a href="{{ route('buku.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('buku.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700' }}">
                    📚 Daftar & Kelola Buku
                </a>
            </li>
        @endcan

        {{-- Data Pengguna & Penetapan Role --}}
        @can('kelola-data-pengguna')
            <li>
                <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('users.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700' }}">
                    👥 Kelola Pengguna & Role
                </a>
            </li>
        @endcan

        {{-- Peminjaman --}}
        <li>
            <a href="{{ route('peminjaman.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('peminjaman.index') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700' }}">
                📋 @role('siswa') Peminjaman Saya @else Kelola Peminjaman @endrole
            </a>
        </li>

        @can('mengajukan-peminjaman')
            <li>
                <a href="{{ route('peminjaman.create') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('peminjaman.create') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700' }}">
                    ➕ Ajukan Peminjaman
                </a>
            </li>
        @endcan

        {{-- Pengembalian --}}
        @can('kelola-pengembalian')
            <li>
                <a href="{{ route('pengembalian.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('pengembalian.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700' }}">
                    🔄 Pengembalian Buku
                </a>
            </li>
        @endcan

        {{-- Laporan --}}
        @can('lihat-laporan-perpustakaan')
            <li>
                <a href="{{ route('laporan.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('laporan.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700' }}">
                    📈 Laporan Perpustakaan
                </a>
            </li>
        @endcan

        {{-- Profil --}}
        @can('lihat-profil-sendiri')
            <li>
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('profile.edit') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700' }}">
                    👤 Profil Saya
                </a>
            </li>
        @endcan
    </ul>
</div>
