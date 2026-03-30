<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MuaPackage;
use Illuminate\Http\Request;

class PaketMuaController extends Controller
{
    public function index()
    {
        return view('modules.paket-mua.index', [
            'packages' => MuaPackage::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:mua_packages,code'],
            'name' => ['required', 'string', 'max:100'],
            'facilities' => ['required', 'string'],
            'duration_hours' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,promo,inactive'],
        ]);

        MuaPackage::create($data);

        return redirect()->route('admin.paket-mua')->with('success', 'Paket berhasil ditambahkan.');
    }

    public function update(Request $request, MuaPackage $paketMua)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:mua_packages,code,'.$paketMua->id],
            'name' => ['required', 'string', 'max:100'],
            'facilities' => ['required', 'string'],
            'duration_hours' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,promo,inactive'],
        ]);

        $paketMua->update($data);

        return redirect()->route('admin.paket-mua')->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(MuaPackage $paketMua)
    {
        $paketMua->delete();

        return redirect()->route('admin.paket-mua')->with('success', 'Paket berhasil dihapus.');
    }
}
