<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DestinationController extends Controller
{
    /**
     * Halaman publik: daftar destinasi dengan search & pagination.
     */
    public function index(Request $request)
    {
        $query = $request->input('q', '');

        $destinations = Destination::query()
            ->when($query, fn($q) => $q->where('name', 'LIKE', "%{$query}%")
                                       ->orWhere('wilayah', 'LIKE', "%{$query}%"))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('destinations.index', compact('destinations', 'query'));
    }

    /* =============================================
       ADMIN SECTION (dilindungi middleware 'auth')
    ============================================= */

    /**
     * Halaman admin: tabel semua destinasi.
     */
    public function adminIndex()
    {
        $destinations = Destination::orderBy('name')->paginate(15);
        return view('admin.index', compact('destinations'));
    }

    /**
     * Tampilkan form tambah destinasi baru.
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Simpan destinasi baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'wilayah' => 'required|string|max:255',
            'image'   => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'link'    => 'nullable|url|max:500',
        ]);

        // Upload gambar ke storage/app/public/destinations/
        $ext  = $request->file('image')->getClientOriginalExtension();
        $path = $request->file('image')->storeAs(
            'destinations',
            Str::slug($request->name) . '-' . time() . '.' . $ext,
            'public'
        );

        Destination::create([
            'name'    => $request->name,
            'wilayah' => $request->wilayah,
            'image'   => $path,
            'link'    => $request->link,
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Destinasi "' . $request->name . '" berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit destinasi.
     */
    public function edit($id)
    {
        $destination = Destination::findOrFail($id);
        return view('admin.edit', compact('destination'));
    }

    /**
     * Update data destinasi. Jika ada gambar baru, hapus yang lama.
     */
    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);

        $request->validate([
            'name'    => 'required|string|max:255',
            'wilayah' => 'required|string|max:255',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'link'    => 'nullable|url|max:500',
        ]);

        $data = [
            'name'    => $request->name,
            'wilayah' => $request->wilayah,
            'link'    => $request->link,
        ];

        // Ganti gambar jika ada file baru yang di-upload
        if ($request->hasFile('image')) {
            // Hapus file lama dari storage
            if ($destination->image && Storage::disk('public')->exists($destination->image)) {
                Storage::disk('public')->delete($destination->image);
            }

            $ext  = $request->file('image')->getClientOriginalExtension();
            $data['image'] = $request->file('image')->storeAs(
                'destinations',
                Str::slug($request->name) . '-' . time() . '.' . $ext,
                'public'
            );
        }

        $destination->update($data);

        return redirect()->route('admin.index')
            ->with('success', 'Destinasi "' . $destination->name . '" berhasil diperbarui!');
    }

    /**
     * Hapus destinasi beserta file gambarnya.
     */
    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);

        // Hapus file gambar dari storage
        if ($destination->image && Storage::disk('public')->exists($destination->image)) {
            Storage::disk('public')->delete($destination->image);
        }

        $name = $destination->name;
        $destination->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Destinasi "' . $name . '" berhasil dihapus.');
    }
}
