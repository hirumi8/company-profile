<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(): View
    {
        return view('admin.equipment.index', [
            'equipmentItems' => Equipment::orderBy('name')->paginate(12),
        ]);
    }

    public function report()
    {
        $equipmentItems = Equipment::orderBy('name')->get();

        return Pdf::loadView('admin.equipment.report', compact('equipmentItems'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-armada.pdf');
    }

    public function create(): View
    {
        return view('admin.equipment.form', ['equipment' => new Equipment()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        unset($data['image']);
        $data['image'] = $this->storeImage($request);

        Equipment::create($data);

        return redirect()->route('admin.equipment.index')->with('status', 'Armada berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment): View
    {
        return view('admin.equipment.form', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $data = $this->validatedData($request, $equipment);
        unset($data['image']);
        $newImage = $this->storeImage($request);

        if ($newImage !== null) {
            $this->deleteStoredImage($equipment->getAttribute('image'));
            $data['image'] = $newImage;
        }

        $equipment->update($data);

        return redirect()->route('admin.equipment.index')->with('status', 'Armada berhasil diperbarui.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        $this->deleteStoredImage($equipment->getAttribute('image'));
        $equipment->delete();

        return redirect()->route('admin.equipment.index')->with('status', 'Armada berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Equipment $equipment = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'brand' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', 'max:100'],
            'power' => ['required', 'string', 'max:100'],
            'payload' => ['required', 'string', 'max:100'],
            'units' => ['required', 'string', 'max:50'],
            'image' => [$equipment ? 'nullable' : 'required', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'source' => ['nullable', 'url', 'max:2048'],
        ]);
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')->storePublicly('uploads/equipment', 'public');

        if ($path === false) {
            abort(500, 'Gambar armada gagal disimpan.');
        }

        return $path;
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path !== null && ! str_starts_with($path, 'company/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
