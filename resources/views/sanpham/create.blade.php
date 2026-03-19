@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Thêm sản phẩm</h2>
    <form action="{{ route('sanpham.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Mã SP</label>
            <input type="text" name="maSP" class="form-control" value="{{ old('maSP') }}">
            @error('maSP') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3">
            <label>Tên SP</label>
            <input type="text" name="tenSP" class="form-control" value="{{ old('tenSP') }}">
            @error('tenSP') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3">
            <label>Mã danh mục</label>
            <input type="text" name="maDanhMuc" class="form-control" value="{{ old('maDanhMuc') }}">
            @error('maDanhMuc') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <button class="btn btn-success">Lưu</button>
        <a href="{{ route('sanpham.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
@endsection