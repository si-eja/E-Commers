<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ToastCity</title>
    <link rel="shortcut icon" href="{{ asset('favicon/toascity.jpeg') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('assets/Boostrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/fontawesome/css/all.min.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .nav-link.active{
            font-weight: bold
        }
        a{
            text-decoration: none;
            color: white;
            font-weight: 400;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-sm navbar-dark d-flex flex-column">
    <div class="container-fluid bg-black" style="height: 70px;">
        <div class="container d-flex justify-content-between">
            <div class="container d-flex gap-3">
                <img src="{{ asset('assets/toascity.jpeg') }}" alt="" style="width: 120px; height: 40px;">
            </div>
            <form class="d-flex me-5" style="width: 50%;" action="{{ route('search') }}" method="GET">
                @csrf
                <input class="form-control me-2" type="text" placeholder="Search" name="keyword">
                <button class="btn btn-dark" type="submit">Cari</button>
            </form>
            <div class="d-flex justify-content-end gap-5">
                <div class="collapse navbar-collapse" id="collapsibleNavbar">
                    <ul class="navbar-nav gap-3">
                        @if (Auth::check())
                        <div class="mt-2">
                            <a href="{{ route("cart") }}">
                                <div class="d-flex">
                                    <i><div class="fa-solid fa-cart-shopping fs-4"></div></i>
                                </div>
                            </a>
                        </div>
                        <div class="dropdown">
                        <button type="button" class="btn btn-dark dropdown-toggle d-flex gap-2 justify-content-center" data-bs-toggle="dropdown">
                            <img src="{{ asset('storage/img-member/'. Auth::user()->member->image) }}" alt="" style="width: 30px; height: 30px;" class="rounded">
                            <p>{{ Auth::user()->member->name }}</p>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('invoice', Crypt::encrypt( Auth::user()->member->id )) }}">Invoice</a></li>
                            <li><a class="dropdown-item" href="{{ route('edit.profile', Crypt::encrypt( Auth::user()->member->id )) }}">Edit Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('logout') }}">Logout</a></li>
                        </ul>
                        </div>
                        @else
                            <a class="btn btn-dark text-warning" href="{{ route('login') }}">Login</a>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container rounded-bottom-5 bg-secondary d-flex justify-content-center">
        <div class="d-flex">
            <div class="m-1">
                <a href="/" class="text-black text-bold text-decoration-none text-center btn btn-warning">Home</a>
            </div>
            <div class="m-1">
                <a href="/product/all" class="text-black text-bold text-decoration-none text-center btn btn-warning">Product</a>
            </div>
        </div>
    </div>
</nav>
    @yield('content')
</body>
<footer class="footer bg-black mt-6">
    <div class="container-fluid d-flex flex-column bg-black p-4">
            <div class="container d-flex">
                <div style="width: 50%;">
                    <img src="{{ asset('assets/toascity.jpeg') }}" style="height: 70%; width: 70%;" alt="">
                </div>
                <div class="container-fluid">
                    <div class="row text-start text-white">
                        <div class="col-5" style="font-weight: 900; font-size: large;">About</div>
                        <div class="col-4" style="font-weight: 900; font-size: large;">Sosial Media</div>
                    </div>
                    <hr class="bg-white">
                    <div class="row mb-5">
                        <div class="col-5 d-flex text-start text-white">ToastCity yang dikembangkan oleh 2 orang pemuda bernama Fauzan Rizaldy dan Naufal Hasan,
                            berawal pada 2025-03-01 yang bermula dari menjual roti dan berkembang sampai sekarang
                        </div>
                        <div class="col-4 d-flex flex-column gap-2 text-white">
                            <a href="https://www.instagram.com/toastciety" class="d-flex">
                                <i class="fa-brands fa-instagram"></i>
                                <span class="ms-2">@toastcity</span>
                            </a>
                            <a href="https://www.tiktok.com/@toast.society" class="d-flex">
                                <i class="fa-brands fa-tiktok"></i>
                                <span class="ms-2">@ToastCity</span>
                            </a>
                            <a href="https://wa.me/6281292772366" class="d-flex">
                                <i class="fa-brands fa-whatsapp"></i>
                                <span class="ms-2">+628123456789</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid text-center text-dark bg-secondary p-3" style="font-weight: 700">
            @copyright 2025 ToastCity
        </div>
</footer>
</html>
<script src="{{ asset('assets/Boostrap/js/bootstrap.bundle.min.js') }}"></script>
