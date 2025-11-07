<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
   public function index()
{
    $divisions = Division::with(['programs', 'galleries'])->get();
    return view('divisions.index', compact('divisions'));
}


    public function create()
    {
        return view('divisions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $division = Division::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                try {
                    $path = $image->store('public/division-galleries');
                    $path = str_replace('public/', '', $path); // Remove 'public/' from path for correct URL
                    
                    $division->galleries()->create([
                        'image_path' => $path
                    ]);
                } catch (\Exception $e) {
                    // Log the error if needed
                    \Log::error('Failed to upload image: ' . $e->getMessage());
                }
            }
        }

        return redirect()->route('divisions.index')->with('success', 'Divisi berhasil ditambahkan!');
    }

    public function edit(Division $division)
    {
        return view('divisions.edit', compact('division'));
    }

    public function update(Request $request, Division $division)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable'
        ]);

        $division->update($request->all());
        return redirect()->route('divisions.index')->with('success', 'Divisi berhasil diperbarui!');
    }

    public function destroy(Division $division)
    {
        $division->delete();
        return redirect()->route('divisions.index')->with('success', 'Divisi berhasil dihapus!');
    }
    public function show(Division $division)
    {
        $division->load(['programs', 'galleries']);
        return view('divisions.show', compact('division'));
    }

    
}
