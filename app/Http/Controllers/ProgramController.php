<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Division;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::with('division')->get();
        return view('programs.index', compact('programs'));
    }

    public function create()
    {
        $divisions = Division::all();
        return view('programs.create', compact('divisions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'division_id' => 'required|exists:divisions,id'
        ]);

        Program::create($request->only(['division_id', 'name', 'description', 'start_date', 'end_date']));
        return redirect()->route('programs.index')->with('success', 'Program kerja berhasil ditambahkan!');
    }

    public function edit(Program $program)
    {
        $divisions = Division::all();
        return view('programs.edit', compact('program', 'divisions'));
    }

    public function update(Request $request, Program $program)
    {
        $request->validate([
            'division_id' => 'required|exists:divisions,id',
            'name' => 'required',
            'description' => 'nullable',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $program->update($request->only(['division_id', 'name', 'description', 'start_date', 'end_date']));

        return redirect()->route('programs.index')->with('success', 'Program berhasil diperbarui!');
    }

    public function destroy(Program $program)
    {
        $program->delete();
        return redirect()->route('programs.index')->with('success', 'Program berhasil dihapus!');
    }

    public function storeInDivision(Request $request, Division $division)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable',
        ]);

        $division->programs()->create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('divisions.show', $division->id)
                         ->with('success', 'Program kerja berhasil ditambahkan!');
    }
}
