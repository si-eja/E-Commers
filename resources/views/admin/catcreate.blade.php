@extends('admin.admtemp')
@section('admin')
    <div class="container mt-4 mb-4 d-flex flex-column justify-content-center">
        <div class="container bg bg-light rounded" style="margin-bottom: 28%">
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Validate Invalid</strong>
                <ul>
                    @foreach ($errors->all() as $item)
                    <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <h4>Tambah kategori</h4>
        <hr>
        <form action="{{ route('admin.category.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3 mt-3">
                <label for="name" class="form-label">Input Kategori</label>
                <input type="text" name="name" id="name" class="form-control">
            </div>
            <div class="mb-3 mt-3">
                <input type="submit" value="Tambah kategori" class="btn btn-dark w-100">
            </div>
        </form>
        </div>
    </div>
@endsection