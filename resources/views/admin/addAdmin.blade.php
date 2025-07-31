@extends('admin.admtemp')
@section('admin')
<style>
    h5{
        color: orange;
        font-weight: 500;
    }
    a:hover{
        font-size: large;
    }
</style>
    <div class="cotainer d-flex justify-content-center align-content-center m-5" style="height: 100%">
        <div class="p-3 bg-black d-flex rounded justify-content-evenly" style="height: 100%;">
            <div class="d-flex flex-column justify-content-center align-content-center p-4 pt-5 pb-5" style="width: 100%;">
                <img src="{{ asset('assets/toascity.jpeg') }}" alt="" style="width: 80%; height: 60%;">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            <form action="{{ route('reg.admin') }}" method="post" enctype="multipart/form-data" style="width: 90%; padding: 5%;">
                @csrf
                <h5 class="mt-4">Foto profile</h5>
                <input type="file" name="image" id="image" class="form-control">
                
                <h5 class="mt-2">Nama admin</h5>
                <input type="text" name="name" id="name" class="form-control">
                
                <h5 class="mt-2">KTP</h5>
                <input type="file" name="ktp" id="ktp" class="form-control">

                <h5 class="mt-2">No kontak</h5>
                <input type="number" name="phone" id="phone" class="form-control">

                <h5 class="mt-2">Email</h5>
                <input type="email" name="email" id="email" class="form-control">

                <h5 class="mt-2">Password</h5>
                <input type="password" name="password" id="password" class="form-control">

                <div class="d-flex justify-content-center mt-3">
                    <input type="submit" value="Buat akun" class="btn btn-dark" style="color: orange; width: 100%; font-weight: 600; font-size: larger;">
                </div>
            </form>
        </div>
    </div>
@endsection
