<?php

namespace App\Http\Controllers\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Models\ProfileLocation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $this->validateLocation($request);
        ProfileLocation::create($validated);
        return back()->with('success', 'Lokasi berhasil ditambahkan.')->with('active_tab', 'location');
    }

    public function update(Request $request, ProfileLocation $location)
    {
        $validated = $this->validateLocation($request);
        $location->update($validated);
        return back()->with('success', 'Lokasi berhasil diperbarui.')->with('active_tab', 'location');
    }

    public function destroy(ProfileLocation $location)
    {
        $location->delete();
        return back()->with('success', 'Lokasi berhasil dihapus.')->with('active_tab', 'location');
    }

    private function validateLocation(Request $request): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'operating_hours' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'building_photo' => ['nullable', Rule::in(array_keys(ProfileLocation::BUILDING_PHOTOS))],
            'facilities' => 'nullable|array',
            'facilities.*' => 'nullable|string|max:255',
            'map_embed' => [
                'bail',
                'nullable',
                'string',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value !== null && trim((string) $value) !== '' && ProfileLocation::extractMapEmbedUrl((string) $value) === null) {
                        $fail('Link/embed peta harus berupa URL atau kode iframe Google Maps Embed yang valid.');
                    }
                },
            ],
        ]);

        if (isset($validated['facilities']) && is_array($validated['facilities'])) {
            $validated['facilities'] = array_values(array_filter(
                array_map(fn ($item) => trim((string) $item), $validated['facilities']),
                fn (string $item) => $item !== ''
            ));
        }

        $validated['map_embed'] = ProfileLocation::extractMapEmbedUrl($validated['map_embed'] ?? null);

        return $validated;
    }
}
