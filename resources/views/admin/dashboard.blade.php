@extends('admin.admtemp')
@section('admin')
    <div class="container mt-4 mb-4">
        <div class="container d-flex flex-column">
            <div class="rounded bg-light p-4">
                <h3>Member : {{ $member->count() }}</h3>
                <div class="mb-2" style="overflow-y: scroll; height: 330px;">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Member</th>
                            <th>No Kontak</th>
                            <th>Alamat</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ($member as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->phone }}</td>
                                <td>{{ $item->address }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <hr>
            <div class="rounded bg-light p-4">
                <h3>Admin : {{ $admin->count() }}</h3>
                <div class="mb-2" style="overflow-y: scroll; height: 330px;">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama admin</th>
                            <th>No Kontak</th>
                            <th>KTP</th>
                            <th>Foto</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ($admin as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->phone }}</td>
                                <td>
                                    <img src="{{ asset('storage/ktp-admin/'.$item->ktp) }}" alt="" style="width: 164px; height: 100px;">
                                </td>
                                <td>
                                    <img src="{{ asset('storage/img-admin/'.$item->image) }}" alt="" style="width: 100px; height: 100px;">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
