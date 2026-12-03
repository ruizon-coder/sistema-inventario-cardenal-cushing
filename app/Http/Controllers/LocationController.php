<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        return view('locations.index', [
            'rows' => Location::latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('locations.form', ['row' => new Location()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('locations', 'public');
        }
        Location::create($data);

        return redirect()->route('ubicaciones.index')
            ->with('ok', 'Ubicación creada correctamente.');
    }

    public function edit(Location $location): View
    {
        return view('locations.form', ['row' => $location]);
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $data = $this->validatedData($request);
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('locations', 'public');
        } elseif ($request->boolean('remove_photo')) {
            $data['photo_path'] = null;
        }
        $previousPhoto = $location->photo_path;
        $location->update($data);
        if ($previousPhoto && $previousPhoto !== $location->photo_path) {
            Storage::disk('public')->delete($previousPhoto);
        }

        return redirect()->route('ubicaciones.index')
            ->with('ok', 'Ubicación actualizada correctamente.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->items()->exists()) {
            return back()->withErrors([
                'delete' => 'No se puede eliminar una ubicación que tiene ítems.',
            ]);
        }

        $previousPhoto = $location->photo_path;
        $location->delete();
        if ($previousPhoto) {
            Storage::disk('public')->delete($previousPhoto);
        }

        return back()->with('ok', 'Ubicación eliminada.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'place' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_photo' => ['sometimes', 'boolean'],
        ]);
        unset($data['photo'], $data['remove_photo']);
        return $data;
    }
}
