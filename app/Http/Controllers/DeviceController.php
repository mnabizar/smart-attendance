<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DeviceController extends Controller
{
    public function index(Request $request)
    {
        $query = Device::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('device_code', 'like', "%{$search}%")
                  ->orWhere('device_name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $devices = $query->latest()->paginate(10)->withQueryString();

        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        return view('devices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_code' => [
                'required',
                'string',
                'max:50',
                'unique:devices,device_code',
            ],
            'device_name' => ['required', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:150'],
            'is_active' => ['required', 'boolean'],
        ]);

        $validated['device_code'] = strtoupper(trim($validated['device_code']));

        Device::create($validated);

        return redirect()->route('devices.index')
            ->with('success', 'Perangkat berhasil didaftarkan.');
    }

    public function edit(Device $device)
    {
        return view('devices.edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $validated = $request->validate([
            'device_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('devices', 'device_code')->ignore($device->id),
            ],
            'device_name' => ['required', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:150'],
            'is_active' => ['required', 'boolean'],
        ]);

        $validated['device_code'] = strtoupper(trim($validated['device_code']));

        $device->update($validated);

        return redirect()->route('devices.index')
            ->with('success', 'Data perangkat berhasil diperbarui.');
    }

    public function destroy(Device $device)
    {
        // Nonaktifkan perangkat, jangan hapus riwayat absensinya.
        $device->update(['is_active' => false]);

        return redirect()->route('devices.index')
            ->with('success', 'Perangkat berhasil dinonaktifkan.');
    }
}
