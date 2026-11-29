<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierController extends Controller{
    public function index(){
        $data = Supplier::orderBy('id')->get();
        return view('admin.supplier.index', compact('data'));
    }
    
    public function create(){
        return view('admin.supplier.create');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'nama' => [
                'required', 'string', 'max:100', function ($attribute, $value, $fail){
                    $exists = \App\Models\Supplier::whereRaw('LOWER(nama) = ?', [mb_strtolower(trim($value))])->exists(); //biar g case sensitive
                    if ($exists){
                        $fail('Nama supplier sudah ada');
                    }
                }
            ],
            'lokasi' => 'nullable|string|max:255',
            'kontak' => 'nullable|string|max:30',
        ], [
            'nama.unique' => 'Nama supplier sudah pernah ada',
        ]);
        Supplier::create($validated);
        return redirect()->route('supplier.index')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function edit(string $id){
        $s = Supplier::findOrFail($id);
        return view('admin.supplier.edit', compact('s'));
    }

    public function update(Request $request, string $id)
    {
        $s = Supplier::findOrFail($id);
        $validated = $request->validate([
            'nama' => [
                'required', 'string', 'max:100', function ($attribute, $value, $fail) use ($id){
                    $exists = \App\Models\Supplier::whereRaw('LOWER(nama) = ?', [mb_strtolower(trim($value))])
                        ->where('id', '!=', $id)
                        ->exists();

                    if ($exists){
                        $fail('Nama supplier sudah ada');
                    }
                }
            ],
            'lokasi' => 'nullable|string|max:255',
            'kontak' => 'nullable|string|max:30',
        ]);
        $s->update($validated);
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $s = Supplier::findOrFail($id);
        $s->delete();
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil dihapus');
    }
}
