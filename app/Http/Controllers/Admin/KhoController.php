<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kho;
use App\Models\LoHang;
use Illuminate\Http\Request;

class KhoController extends Controller
{
    public function index()
    {
        $khos = Kho::paginate(15);
        return view('admin.kho.index', compact('khos'));
    }

    public function update(Request $request, $id)
    {
        $kho = Kho::findOrFail($id);
        
        $request->validate([
            'Ten' => 'required|string|max:100',
            'DiaChi' => 'required|string|max:255',
            'TrangThai' => 'required|string|max:50'
        ]);

        $kho->update($request->all());

        return redirect()->route('admin.kho.index')
            ->with('success', 'Cập nhật kho thành công');
    }
}
