@extends('admin.admtemp')
@section('admin')
    <div class="container mt-5 mb-4">
        <div class="bg bg-light rounded p-3">
        <h4>Add New Product</h4>
        <hr>
        <form action="{{ route('admin.product.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3 mt-3">
                <label for="name" class="form-label">Input nama</label>
                <input type="text" name="name" id="name" class="form-control">
            </div>
            <div class="mb-3 mt-3">
                <label for="price" class="form-label">Input harga</label>
                <input type="number" name="price" id="price" class="form-control" min="0">
            </div>
            <div class="mb-3 mt-3">
                <label for="decription" class="form-label">Deskripsi</label>
                <textarea name="description" id="description" rows="5" class="form-control"></textarea>
            </div>
            <div class="mb-3 mt-3">
                <label for="image" class="form-label">Tambahkan gambar</label>
                <input type="file" name="image" id="image" class="form-control">
            </div>
            <div class="mb-3 mt-3">
                <label for="category_id" class="form-label">Pilihan kategori</label>
                <select name="category_id" id="category_id" class="form-select">
                    @foreach ($category as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <hr>
            <div class="mb-3 mt-3">
                <input type="submit" value="Tambah" class="btn btn-dark w-100">
            </div>
        </form>
        </div>
    </div>
@endsection