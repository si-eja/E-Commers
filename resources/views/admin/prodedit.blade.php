@extends('admin.admtemp')
@section('admin')
    <div class="container mt-5 mb-4">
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
        <div class="bg bg-light rounded p-3">
        <h4>Ubah varian menu</h4>
        <hr>
        <form action="{{ route('admin.product.update', Crypt::encrypt($product->id)) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3 mt-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $product->name }}">
            </div>
            <div class="mb-3 mt-3">
                <label for="price" class="form-label">Harga</label>
                <input type="number" name="price" id="price" class="form-control" min="0" value="{{ $product->price }}">
            </div>
            <div class="mb-3 mt-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" id="description" rows="5" class="form-control">{{ $product->description }}</textarea>
            </div>
            <div class="mb-3 mt-3">
                <label for="image" class="form-label">Gambar varian</label>
                <img src="{{ asset('storage/img-product/'.$product->image) }}" alt="" style="width: 100px; height: 100px;">
                <input type="file" name="image" id="image" class="form-control" value="{{ $product->image }}">
            </div>
            <div class="mb-3 mt-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select name="category_id" id="category_id" class="form-select">
                    @foreach ($category as $item)
                    <option value="{{ $item->id }}"{{ $product->category_id == $item->id ? "selected" : "" }}>{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <hr>
            <div class="mb-3 mt-3">
                <input type="submit" value="SAVE" class="btn btn-dark w-100">
            </div>
        </form>
        </div>
    </div>
@endsection