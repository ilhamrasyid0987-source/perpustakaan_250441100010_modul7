<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;
use App\Http\Resources\BukuResource;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Buku::query()
            ->with('kategori')
            ->withCount('peminjamans');

        if ($search = $request->query('cari')) {
            $query->where(function ($query) use ($search) {
                $query->where('judul', 'like', '%'.$search.'%')
                    ->orWhere('penulis', 'like', '%'.$search.'%');
            });
        }

        if ($kategori = $request->query('kategori')) {
            $query->where('kategori_id', $kategori);
        }

        if ($tahun = $request->query('tahun')) {
            $query->where('tahun_terbit', $tahun);
        }

        $books = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'data' => BukuResource::collection($books->items())->resolve(),
            'links' => [
                'first' => $books->url(1),
                'last' => $books->url($books->lastPage()),
                'prev' => $books->previousPageUrl(),
                'next' => $books->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $books->currentPage(),
                'from' => $books->firstItem(),
                'last_page' => $books->lastPage(),
                'per_page' => $books->perPage(),
                'to' => $books->lastItem(),
                'total' => $books->total(),
            ],
        ]);
    }

public function store(StoreBukuRequest $request): JsonResponse
{
    $validated = $request->validate(
        $request->rules(),
        $request->messages(),
        $request->attributes(),
    );

    $buku = Buku::create($validated)->load('kategori');

    return response()->json(['data' => new BukuResource($buku)], 201);
}

    public function show(string $id): JsonResponse
    {
        $buku = Buku::query()
            ->with(['kategori', 'peminjamans'])
            ->find($id);

        if (! $buku) {
            return response()->json(['message' => 'not found'], 404);
        }

        return response()->json(['data' => new BukuResource($buku)]);
    }

    public function update(UpdateBukuRequest $request, string $id): JsonResponse
    {
        $buku = Buku::query()->find($id);

        if (! $buku) {
            return response()->json(['message' => 'not found'], 404);
        }

        $validated = $request->validate(
            $request->rules(),
            $request->messages(),
            $request->attributes(),
        );

        $buku->update($validated);

        return response()->json(['data' => new BukuResource($buku->fresh()->load('kategori'))]);
    }

    public function destroy(string $id): JsonResponse
    {
        $buku = Buku::query()->find($id);

        if (! $buku) {
            return response()->json(['message' => 'not found'], 404);
        }

        $buku->delete();

        return response()->json(['message' => 'Buku berhasil dihapus']);
    }

    public function rekapBukuPerKategori(): JsonResponse
    {
        $data = Kategori::query()
            ->withCount('bukus')
            ->get(['id', 'nama'])
            ->map(fn (Kategori $kategori) => [
                'kategori_id' => $kategori->id,
                'kategori' => $kategori->nama,
                'jumlah_buku' => $kategori->bukus_count,
            ]);

        return response()->json(['data' => $data]);
    }

    public function rekapPeminjamanPerBuku(): JsonResponse
    {
        $data = Buku::query()
            ->withCount('peminjamans')
            ->orderBy('judul')
            ->get(['id', 'judul'])
            ->map(fn (Buku $buku) => [
                'buku_id' => $buku->id,
                'judul' => $buku->judul,
                'total_peminjaman' => $buku->peminjamans_count,
            ]);

        return response()->json(['data' => $data]);
    }
}
