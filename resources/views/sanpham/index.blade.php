@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Danh sách sản phẩm</h2>
    <a href="{{ route('sanpham.create') }}" class="btn btn-primary mb-2">Thêm mới</a>
    <a href="{{ route('sanpham.trashed') }}" class="btn btn-warning mb-2">Thùng rác</a>

    <form action="{{ route('sanpham.index') }}" method="GET" class="mb-3">
        <input type="text" name="keyword" value="{{ $keyword ?? '' }}" placeholder="Tìm kiếm..." class="form-control" style="width:300px; display:inline-block;">
        <button class="btn btn-secondary">Tìm</button>
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Mã SP</th>
            <th>Tên SP</th>
            <th>Mã danh mục</th>
            <th>Hành động</th>
        </tr>
        @foreach($sanphams as $sp)
        <tr>
            <td>{{ $sp->id }}</td>
            <td>{{ $sp->maSP }}</td>
            <td>{{ $sp->tenSP }}</td>
            <td>{{ $sp->maDanhMuc }}</td>
            <td>
                <a href="{{ route('sanpham.edit', $sp->id) }}" class="btn btn-sm btn-info">Sửa</a>
                <form action="{{ route('sanpham.destroy', $sp->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Bạn chắc chắn muốn xóa?');" class="btn btn-sm btn-danger">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    {{ $sanphams->withQueryString()->links() }}
</div>
@endsection