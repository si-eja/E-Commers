@extends('template')
@section('content')
    <div class="container" style="margin-bottom: 20%;">
        <h3> Hasil Pencarian :{{ $keyword }}</h3>
        <div class="rounded bg-light d-flex gap-2" style="height: 430px; overflow-x: scroll; width: 100%;">
            @forelse ($product as $item)
            <div class="card" style="width: 300px;">
                <img class="card-img-top border-3" style="height: 230px" src="{{ asset('storage/img-product/'.$item->image) }}" alt="Card image">
                <div class="card-body d-flex justify-content-between">
                    <h4 class="card-title">{{ $item->name }}</h4>
                    <label for="" class="p-1 text-dark rounded">Rp {{ number_format($item->price,0,",",".") }}</label>
                </div>
                <hr>
                <a href="{{ route('detail-product', Crypt::encrypt($item->id)) }}" class="btn btn-dark" style="text-decoration: none; color: orange;">Info</a>
                <a href="/cart/{{ Crypt::encrypt($item->id) }}" class="btn btn-warning text-decoration-none">Keranjang</a>
            </div>
            @empty
            <p class="te text-danger text-center">Produk tidak ditemukan</p>
            @endforelse
        </div>
        <hr>
        <div class="mt-4">
            <h4>Rekomendasi Menu</h4>
            <div class="d-flex gap-2 justify-content-start">
                @foreach ($prod as $item)
                <div class="card" style="width: 300px;">
                    <img class="card-img-top border-3" style="height: 230px" src="{{ asset('storage/img-product/'.$item->image) }}" alt="Card image">
                    <div class="card-body d-flex justify-content-between">
                        <h4 class="card-title">{{ $item->name }}</h4>
                        <label for="" class="p-1 text-dark rounded">Rp {{ number_format($item->price,0,",",".") }}</label>
                    </div>
                    <hr>
                    <a href="{{ route('detail-product', Crypt::encrypt($item->id)) }}" class="btn btn-dark" style="text-decoration: none; color: orange;">Info</a>
                    <a href="/cart/{{ Crypt::encrypt($item->id) }}" class="btn btn-warning text-decoration-none">Keranjang</a>
                </div>
                @endforeach
            </div>
        </div>
        <div class="mt-4">
            <h4>Menu Murah</h4>
            <div class="d-flex gap-2">
                @foreach ($cheapProd as $item)
                <div class="card" style="width: 300px;">
                    <img class="card-img-top border-3" style="height: 230px" src="{{ asset('storage/img-product/'.$item->image) }}" alt="Card image">
                    <div class="card-body d-flex justify-content-between">
                        <h4 class="card-title">{{ $item->name }}</h4>
                        <label for="" class="p-1 text-dark rounded">Rp {{ number_format($item->price,0,",",".") }}</label>
                    </div>
                    <hr>
                    <a href="{{ route('detail-product', Crypt::encrypt($item->id)) }}" class="btn btn-dark" style="text-decoration: none; color: orange;">Info</a>
                    <a href="/cart/{{ Crypt::encrypt($item->id) }}" class="btn btn-warning text-decoration-none">Keranjang</a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection