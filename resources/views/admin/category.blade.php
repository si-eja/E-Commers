@extends('admin.admtemp')
@section('admin')
    <div class="container mt-4 mb-4 d-flex flex-column justify-content-center">
        <div class="container bg bg-light rounded" style="margin-bottom: 6%">
            <h4>Kategori</h4>
            <div style="overflow-y: scroll; overflow-x: hidden; width: 100%; height: 530px;">
                <table class="table table-hover">
                    <thead>
                    <tr>
                        <th class="col-1">No</th>
                        <th class="col-9">Kategori</th>
                        <th class="col-2">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($category as $item)    
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td class="d-flex flex-column">
                        <a href="{{ route('admin.category.edit', Crypt::encrypt($item->id)) }}" class="btn btn-dark">Edit</a>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <hr>
            {{-- {{ route('admin.product.create') }} --}}
            <a href="{{ route('admin.category.create') }}" style="width: 100%; height: 20%;" class="btn btn-dark">Tambahkan kategori baru</a>
        </div>
    </div>
@endsection