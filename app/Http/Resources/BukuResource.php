<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BukuResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'kategori_id' => $this->kategori_id,
            'judul' => $this->judul,
            'judul_buku' => $this->judul,
            'penulis' => $this->penulis,
            'nama_penulis' => $this->penulis,
            'tahun' => $this->tahun_terbit,
            'tahun_terbit' => $this->tahun_terbit,
            'kategori' => $this->kategori ? [
                'id' => $this->kategori->id,
                'nama' => $this->kategori->nama,
            ] : null,
            'peminjamans_count' => $this->peminjamans_count ?? ($this->relationLoaded('peminjamans') ? $this->peminjamans->count() : 0),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
