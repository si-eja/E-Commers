@extends('admin.admtemp')
@section('admin')
    <div class="container mt-4 mb-4 d-flex flex-column justify-content-center">
        <div class="container bg bg-light rounded" style="margin-bottom: 6%;">
            <h4>Menu ToastCity</h4>
            <div style="overflow-y: scroll; overflow-x: hidden; width: 100%; height: 530px;">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="col-1">No</th>
                        <th class="col-2">Gambar</th>
                        <th class="col-2">Varian Menu</th>
                        <th class="col-5">Deskripsi</th>
                        <th class="col-2">Harga</th>
                        <th class="col-2">Aksi</th>
                    </tr>
                </thead>
                    <tbody>
                        @foreach ($product as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <img src="{{ asset('storage/img-product/'.$item->image) }}" alt="" style="width: 150px; height: 150px;">
                            </td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->description }}</td>
                            <td>Rp {{ number_format($item->price,0,",",".") }}</td>
                            <td>
                                <a href="{{ route('admin.product.edit', Crypt::encrypt($item->id)) }}" class="btn btn-dark" style="width: 100%;">Edit</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <hr>
            <a href="{{ route('admin.product.create') }}" style="width: 100%; height: 20%;" class="btn btn-dark">Tambahkan produk baru</a>
        </div>
    </div>
@endsection