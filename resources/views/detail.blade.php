@extends('template')
@section('content')
<div class="container d-flex flex-column justify-content-center mt-4 mb-5">
    <div class="row bg-light rounded" style="width: 100%;">
        <div class="col-3 d-flex justify-content-start" style="height: 300px;">
            <img src="{{ asset('storage/img-product/'.$product->image) }}" alt="" style="border-radius: 16px">
        </div>
        <div class="col-9 d-flex flex-column" style="height: 300px; padding: 30px;">
            <div class="d-flex justify-content-between">
                <div class="d-flex text-black">
                    <h4>{{ $product->name }}</h4>
                </div>
                <div class="d-flex flex-column text-black align-content-start">
                    <h4>Rp {{ number_format($product->price,0,",",".") }}</h4>
                </div>
            </div>
            <div class="mt-5"></div>
            <h4>Deskripsi</h4>
            {{-- {{ Auth::user()->members->name }} --}}
            <div class="d-flex mt-4">
                <p>{{ $product->description }}</p>
            </div>
        </div>
    </div>
    <hr>
    <h4> Produk lainnya </h4>
    <div class="bg-light mt-3 gap-2 justify-content-center d-flex" style="overflow-x: scroll;width: 100%;">
        <div class="d-flex justify-content-center gap-2">
            @foreach ($other as $item)
            <div class="card" style="width:340px;">
                <img class="card-img-top border-3" style="height: 300px" src="{{ asset('storage/img-product/'.$item->image) }}" alt="Card image">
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