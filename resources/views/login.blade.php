@extends('template')
@section('content')
<style>
    h5, h3{
        color: orange;
        font-weight: 500;
    }
    a:hover{
        font-size: large;
    }
</style>
    <div class="cotainer d-flex justify-content-center align-content-center m-5" style="height: 100%; padding-top: 10%; padding-bottom: 10%;">
        <div class="bg-black rounded d-flex justify-content-lg-evenly" style="height: 100%;">
            <div class="d-flex justify-content-center align-content-center p-4 pt-5 pb-5" style="width: 100%;">
                <img src="{{ asset('assets/toascity.jpeg') }}" alt="" style="width: 80%; height: 80%;">
            </div>
            <form action="{{ route('auth.member') }}" method="post" style="width: 90%; padding: 5%;">
                @csrf
                <h3 class="text-center">Login Member</h3>
                <hr class="bg-white">
                <h5 class="">Email</h5>
                <input type="email" name="email" id="email" class="form-control">

                <h5 class="">Password</h5>
                <input type="password" name="password" id="password" class="form-control">

                <div class="d-flex justify-content-start g-2 mt-2">
                    <p style="color: orange">Ga punya akun?..</p>
                    <a href="{{ route('register') }}" class="text-decoration-none" style="color: orange;">buat akun</a>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    <button type="submit" class="btn btn-dark" style="color: orange; width: 100%; font-weight: 600; font-size: larger;">Login</button>
                </div>
            </form>
        </div>
    </div>
@endsection