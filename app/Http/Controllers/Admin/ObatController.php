<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ObatController extends Controller
{
    private function rules(): array
    {
        return [
            'nama' => 'required|string|max:150', 'kategori' => ['required', Rule::in(Obat::KATEGORI)],
            'harga' => 'required|integer|min:0', 'stok' => 'required|integer|min:0', 'exp' => 'required|date',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'kegunaan' => 'nullable|string|max:2000', 'dosis' => 'nullable|string|max:2000', 'peringatan' => 'nullable|string|max:2000',
        ];
    }

    /** Simpan foto upload ke public/uploads/obat; foto lama (hasil upload) dihapus. */
    private function simpanFoto(Request $r, array &$d, ?Obat $lama = null): void
    {
        unset($d['gambar']);
        if (!$r->hasFile('gambar')) return;
        $f = $r->file('gambar');
        $nama = Str::random(24) . '.' . $f->extension();
        $f->move(public_path('uploads/obat'), $nama);
        $d['gambar'] = 'uploads/obat/' . $nama;
        if ($lama) $this->hapusFoto($lama);
    }

    /** Hanya hapus file hasil upload admin; foto bawaan di assets/img/obat tidak disentuh. */
    private function hapusFoto(Obat $o): void
    {
        if ($o->gambar && str_starts_with($o->gambar, 'uploads/obat/')) @unlink(public_path($o->gambar));
    }

    public function index()
    {
        return view('admin.obat', ['obats' => Obat::orderBy('id')->get(), 'suppliers' => Supplier::orderBy('nama')->get(), 'alerts' => Obat::alerts()]);
    }

    public function store(Request $r)
    {
        $d = $r->validate($this->rules());
        $d['resep'] = $d['kategori'] === 'Obat resep';
        $this->simpanFoto($r, $d);
        Obat::create($d);
        return back()->with('ok', 'Tersimpan');
    }

    public function update(Request $r, Obat $obat)
    {
        $d = $r->validate($this->rules());
        $d['resep'] = $d['kategori'] === 'Obat resep';
        $this->simpanFoto($r, $d, $obat);
        $obat->update($d);
        return back()->with('ok', 'Tersimpan');
    }

    public function destroy(Obat $obat)
    {
        $this->hapusFoto($obat);
        $obat->delete();
        return back()->with('ok', 'Dihapus');
    }
}
