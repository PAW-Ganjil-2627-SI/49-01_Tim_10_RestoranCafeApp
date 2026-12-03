<?php

namespace App\Http\Controllers;

use App\Http\Resources\MejaResource;
use App\Models\Meja;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\View\View;

class MejaController extends Controller
{
    public function index(): View
    {
        $meja = Meja::orderBy('id')->get();

        return view('meja.index', compact('meja'));
    }

    public function apiIndex(): AnonymousResourceCollection
    {
        return MejaResource::collection(Meja::orderBy('id')->paginate(20));
    }

    public function apiShow(Meja $meja): MejaResource
    {
        return new MejaResource($meja);
    }

    public function create(): View
    {
        return view('meja.create');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $this->validateMeja($request);
        $meja = Meja::create($data);

        if ($request->routeIs('api.v1.*')) {
            return (new MejaResource($meja))->response()->setStatusCode(201);
        }

        return redirect()->route('meja.index')
            ->with('pesan', ['tipe' => 'sukses', 'teks' => 'Data meja berhasil ditambahkan.']);
    }

    public function edit(string $id): View
    {
        $meja = Meja::findOrFail($id);

        return view('meja.edit', compact('meja'));
    }

    public function update(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $meja = Meja::findOrFail($id);
        $partial = $request->routeIs('api.v1.*') && $request->isMethod('PATCH');
        $meja->update($this->validateMeja($request, $partial));

        if ($request->routeIs('api.v1.*')) {
            return (new MejaResource($meja))->response()->setStatusCode(200);
        }

        return redirect()->route('meja.index')
            ->with('pesan', ['tipe' => 'sukses', 'teks' => 'Data meja berhasil diperbarui.']);
    }

    public function destroy(Request $request, string $id): RedirectResponse|Response
    {
        $meja = Meja::findOrFail($id);
        $meja->delete();

        if ($request->routeIs('api.v1.*')) {
            return response()->noContent();
        }

        return redirect()->route('meja.index')
            ->with('pesan', ['tipe' => 'sukses', 'teks' => 'Data meja berhasil dihapus.']);
    }

    /** @return array<string, mixed> */
    private function validateMeja(Request $request, bool $partial = false): array
    {
        $rules = [
            'nomor' => ['required', 'string', 'max:10'],
            'kapasitas' => ['required', 'integer', 'in:2,4,8'],
            'zonasi' => ['required', 'in:Indoor,Outdoor,VIP'],
            'status' => ['required', 'in:Available,Occupied,Booked'],
        ];

        if ($partial) {
            $rules = array_map(fn (array $rule): array => ['sometimes', ...$rule], $rules);
        }

        return $request->validate($rules);
    }
}
