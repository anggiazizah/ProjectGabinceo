<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Supplier::orderBy('id')->get();
        return view('admin.supplier.index', compact('data')); //sementara index dlu, yg lain nanti
    }
}
