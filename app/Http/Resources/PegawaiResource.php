<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PegawaiResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama_pegawai' => $this->nama_pegawai,
            'nomor_kontak' => $this->nomor_kontak,
            'jabatan' => $this->jabatan,
            'status' => $this->status,
        ];
    }
}
