<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use Illuminate\Http\Request;

class SanPhamController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->get('keyword');
        $sanphams = SanPham::when($keyword, function($query, $keyword) {
            $query->where('maSP', 'like', "%$keyword%")
                  ->orWhere('tenSP', 'like', "%$keyword%")
                  ->orWhere('maDanhMuc', 'like', "%$keyword%");
        })->orderBy('id', 'desc')->paginate(10);

        return view('sanpham.index', compact('sanphams', 'keyword'));
    }

    public function create()
    {
        return view('sanpham.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'maSP' => 'required|max:5|unique:sanpham,maSP',
            'tenSP' => 'required|max:100',
            'maDanhMuc' => 'required|max:10',
        ]);

        SanPham::create($request->all());

        return redirect()->route('sanpham.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    public function edit(SanPham $sanpham)
    {
        return view('sanpham.edit', compact('sanpham'));
    }

    public function update(Request $request, SanPham $sanpham)
    {
        $request->validate([
            'maSP' => 'required|max:5|unique:sanpham,maSP,' . $sanpham->id,
            'tenSP' => 'required|max:100',
            'maDanhMuc' => 'required|max:10',
        ]);

        $sanpham->update($request->all());

        return redirect()->route('sanpham.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy(SanPham $sanpham)
    {
        $sanpham->delete();
        return redirect()->route('sanpham.index')->with('success', 'Xóa sản phẩm thành công!');
    }

    public function forceDelete($id)
    {
        $sanpham = SanPham::withTrashed()->findOrFail($id);
        $sanpham->forceDelete();
        return redirect()->route('sanpham.index')->with('success', 'Xóa vĩnh viễn thành công!');
    }

    public function trashed()
    {
        $sanphams = SanPham::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(10);
        return view('sanpham.trashed', compact('sanphams'));
    }

    public function restore($id)
    {
        $sanpham = SanPham::onlyTrashed()->findOrFail($id);
        $sanpham->restore();
        return redirect()->route('sanpham.index')->with('success', 'Khôi phục sản phẩm thành công!');
    }
}