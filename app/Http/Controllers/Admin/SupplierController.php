<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    private const RULES = ['nama' => 'required|string|max:150', 'kontak' => 'required|string|max:60', 'alamat' => 'required|string|max:255'];

    public function index() { return view('admin.supplier', ['suppliers' => Supplier::orderBy('id')->get()]); }

    public function store(Request $r) { Supplier::create($r->validate(self::RULES)); return back()->with('ok', 'Tersimpan'); }

    public function update(Request $r, Supplier $supplier) { $supplier->update($r->validate(self::RULES)); return back()->with('ok', 'Tersimpan'); }

    public function destroy(Supplier $supplier) { $supplier->delete(); return back()->with('ok', 'Dihapus'); }
}
