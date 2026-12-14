<?php

namespace App\Http\Controllers;

use App\Http\Resources\PegawaiResource;
use App\Models\Pegawai;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PegawaiController extends Controller
{
    public function index(): View
    {
        $pegawai = Pegawai::orderBy('id')->get();

        return view('pegawai.index', compact('pegawai'));
    }

    public function apiIndex(): AnonymousResourceCollection
    {
        return PegawaiResource::collection(Pegawai::orderBy('id')->paginate(20));
    }

    public function apiShow(Pegawai $pegawai): PegawaiResource
    {
        return new PegawaiResource($pegawai);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $pegawai = Pegawai::create($this->validatePegawai($request));

        if ($request->routeIs('api.v1.*')) {
            return (new PegawaiResource($pegawai))->response()->setStatusCode(201);
        }

        return redirect()->route('pegawai.index')
            ->with('pesan', ['tipe' => 'sukses', 'teks' => 'Data pegawai berhasil ditambahkan.']);
    }

    public function edit(string $id): View
    {
        $pegawai = Pegawai::findOrFail($id);

        return view('pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $pegawai = Pegawai::findOrFail($id);
        $partial = $request->routeIs('api.v1.*') && $request->isMethod('PATCH');
        $pegawai->update($this->validatePegawai($request, $partial));

        if ($request->routeIs('api.v1.*')) {
            return (new PegawaiResource($pegawai))->response()->setStatusCode(200);
        }

        return redirect()->route('pegawai.index')
            ->with('pesan', ['tipe' => 'sukses', 'teks' => 'Data pegawai berhasil diperbarui.']);
    }

    public function destroy(Request $request, string $id): RedirectResponse|Response
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        if ($request->routeIs('api.v1.*')) {
            return response()->noContent();
        }

        return redirect()->route('pegawai.index')
            ->with('pesan', ['tipe' => 'sukses', 'teks' => 'Data pegawai berhasil dihapus.']);
    }

    /** @return array<string, mixed> */
    private function validatePegawai(Request $request, bool $partial = false): array
    {
        $rules = [
            'nama_pegawai' => ['required', 'string', 'max:100'],
            'nomor_kontak' => ['required', 'string', 'max:30'],
            'jabatan' => ['required', 'in:Chef,Waiter,Kasir'],
            'status' => ['required', 'in:Aktif,Tidak Aktif'],
        ];

        if ($partial) {
            $rules = array_map(fn (array $rule): array => ['sometimes', ...$rule], $rules);
        }

        return $request->validate($rules);
    }
}
