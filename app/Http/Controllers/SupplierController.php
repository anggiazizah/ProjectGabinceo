<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use Illuminate\Database\QueryException;

class SupplierController extends Controller{
    public function index(Request $request){
        $data = Supplier::when($request->q, function ($query, $q){
            $query->whereRaw('LOWER(nama) LIKE ?', ['%' . mb_strtolower($q) . '%']);
        })
        ->orderBy('id')
        ->paginate(10)
        ->withQueryString();

        return view('admin.supplier.index', compact('data'));
    }
    
    public function create(){
        return view('admin.supplier.create');
    }

    public function store(Request $request){
       $validated = $request->validate([
            'nama' => [
                'required', 'string', 'max:100', function ($attribute, $value, $fail){
                    $exists = \App\Models\Supplier::whereRaw('LOWER(nama) = ?', [mb_strtolower(trim($value))])->exists();
                    if ($exists){
                        $fail('Nama supplier sudah ada');
                    }
                }
            ],
            'lokasi' => 'nullable|string|max:255',
            'kontak' => 'nullable|string|max:30',
        ], [
            'nama.required' => 'Nama supplier wajib diisi',
            'nama.unique' => 'Nama supplier sudah ada',
            'nama.max' => 'Nama supplier maksimal 100 karakter',
            'lokasi.max' => 'Lokasi maksimal 255 karakter',
            'kontak.max' => 'Kontak maksimal 30 karakter',
        ]);
        Supplier::create($validated);
        return redirect()->route('supplier.index')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function edit(string $id){
        $s = Supplier::findOrFail($id);
        return view('admin.supplier.edit', compact('s'));
    }

    public function update(Request $request, string $id){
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
        ],[
            'nama.required' => 'Nama supplier wajib diisi',
            'nama.unique' => 'Nama supplier sudah ada',
            'nama.max' => 'Nama supplier maksimal 100 karakter',
            'lokasi.max' => 'Lokasi maksimal 255 karakter',
            'kontak.max' => 'Kontak maksimal 30 karakter',
        ]);
        $s->update($validated);
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil diperbarui');
    }

    public function destroy(string $id){
        $s = Supplier::findOrFail($id);

        try{
            $s->delete();
        } catch (QueryException $e){
            return back()->with('error', 'Supplier tidak bisa dihapus karena sudah dipakai bahan/transaksi');
        }

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil dihapus');
    }
}
