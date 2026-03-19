@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Sửa sản phẩm</h2>
    <form action="{{ route('sanpham.update', $sanpham->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Mã SP</label>
            <input type="text" name="maSP" class="form-control" value="{{ old('maSP', $sanpham->maSP) }}">
            @error('maSP') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3">
            <label>Tên SP</label>
            <input type="text" name="tenSP" class="form-control" value="{{ old('tenSP', $sanpham->tenSP) }}">
            @error('tenSP') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3">
            <label>Mã danh mục</label>
            <input type="text" name="maDanhMuc" class="form-control" value="{{ old('maDanhMuc', $sanpham->maDanhMuc) }}">
            @error('maDanhMuc') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <button class="btn btn-success">Cập nhật</button>
        <a href="{{ route('sanpham.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
@endsection