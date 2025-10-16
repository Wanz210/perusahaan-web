<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // WAJIB DI-IMPORT

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get(); // Mengambil data terbaru
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        // Validasi, tambahkan validasi untuk gambar
        $validatedData = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Boleh kosong, harus gambar, max 2MB
        ]);

        // Cek jika ada file gambar yang di-upload
        if ($request->hasFile('gambar')) {
            // Simpan gambar ke folder 'public/images/services'
            // dan simpan path-nya ke dalam data yang akan divalidasi
            $validatedData['gambar'] = $request->file('gambar')->store('images/services', 'public');
        }

        Service::create($validatedData);

        return redirect()->route('services.index')
                         ->with('success', 'Layanan baru berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validatedData = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Cek jika ada file gambar baru yang di-upload
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($service->gambar) {
                Storage::disk('public')->delete($service->gambar);
            }
            // Simpan gambar baru dan update path-nya
            $validatedData['gambar'] = $request->file('gambar')->store('images/services', 'public');
        }

        $service->update($validatedData);

        return redirect()->route('services.index')
                         ->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        // Hapus gambar dari storage sebelum menghapus data dari database
        if ($service->gambar) {
            Storage::disk('public')->delete($service->gambar);
        }

        $service->delete();

        return redirect()->route('services.index')
                         ->with('success', 'Data layanan berhasil dihapus.');
    }
}
