@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Thùng rác sản phẩm</h2>
    <a href="{{ route('sanpham.index') }}" class="btn btn-primary mb-2">Quay lại</a>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Mã SP</th>
            <th>Tên SP</th>
            <th>Mã danh mục</th>
            <th>Đã xóa lúc</th>
            <th>Hành động</th>
        </tr>
        @foreach($sanphams as $sp)
        <tr>
            <td>{{ $sp->id }}</td>
            <td>{{ $sp->maSP }}</td>
            <td>{{ $sp->tenSP }}</td>
            <td>{{ $sp->maDanhMuc }}</td>
            <td>{{ $sp->deleted_at }}</td>
            <td>
                <a href="{{ route('sanpham.restore', $sp->id) }}" class="btn btn-sm btn-success">Khôi phục</a>
                <form action="{{ route('sanpham.forceDelete', $sp->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Bạn chắc chắn muốn xóa vĩnh viễn?');" class="btn btn-sm btn-danger">Xóa vĩnh viễn</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    {{ $sanphams->links() }}
</div>
@endsection