<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::with('division');
        
        if ($request->has('division') && $request->division !== '') {
            $query->where('division_id', $request->division);
        }
        
        $galleries = $query->latest()->get();
        $divisions = Division::all();
        
        return view('galleries.index', compact('galleries', 'divisions'));
    }

    public function store(Request $request, Division $division)
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('division-galleries', 'public');
                $division->galleries()->create([
                    'image_path' => $path
                ]);
            }
        }

        return back()->with('success', 'Foto berhasil ditambahkan!');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image_path && Storage::disk('public')->exists($gallery->image_path)) {
            Storage::disk('public')->delete($gallery->image_path);
        }
        
        $gallery->delete();
        return back()->with('success', 'Foto berhasil dihapus!');
    }
}