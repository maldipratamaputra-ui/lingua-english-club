<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index() { $materials = Material::latest()->get(); return view('materials.index', compact('materials')); }
    public function show(Material $material) { return view('materials.show', compact('material')); }
    public function manage() { $materials = Material::latest()->get(); return view('teacher.materials', compact('materials')); }
    public function store(Request $request)
    {
        $data = $request->validate(['title'=>'required|string|max:180','category'=>'required|string|max:80','level'=>'required|string|max:50','summary'=>'required|string|max:500','content'=>'required|string']);
        $data['created_by'] = $request->user()->id;
        Material::create($data);
        return back()->with('success','Materi berhasil ditambahkan.');
    }
    public function destroy(Material $material) { $material->delete(); return back()->with('success','Materi berhasil dihapus.'); }
}
