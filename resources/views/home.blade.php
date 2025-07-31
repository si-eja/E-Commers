@extends('template')
@section('content')
<style>
  .nav-pills .nav-link.active{
    background-color: black;
    color: orange
  }
  .nav-link.hover{
    color: orange
  }
  .nav-link{
    color: black
  }
</style>
<div class="container">
  <div class="container mt-4 d-flex justify-content-center">
      {{-- <img src="{{ asset('assets/toastGround.jpeg') }}" alt="" style="width: 100%; height: 80%; border-radius: 30px;"> --}}
      <div id="demo" class="carousel slide" data-bs-ride="carousel" style="width: 100%; height: 340px;">
       <div class="carousel-indicators">
         <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
         <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
         <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
       </div>

       <div class="carousel-inner" style="border-radius: 20px;height: 100%; width: 100%; border: solid;">
         <div class="carousel-item active h-100">
           <img src="{{ asset('assets/toastGround.png') }}" alt="" class="d-block">
         </div>
         <div class="carousel-item h-100">
           <img src="{{ asset('assets/collips1.png') }}" alt="" class="d-block">
         </div>
         <div class="carousel-item h-100">
           <img src="{{ asset('assets/collips2.png') }}" alt="" class="d-block">
         </div>
       </div>

       <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
         <span class="carousel-control-prev-icon"></span>
       </button>
       <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
         <span class="carousel-control-next-icon"></span>
       </button>
     </div>
     <hr>
  </div>
  <hr>
  <div class="container p-1 mb-5">
    <div class="d-flex mb-4">
      <div class="col-md-2 mb-3 mt-4 ">
        <h5>Category Menu</h5>
        <ul class="nav nav-pills d-flex flex-column" role="tablist">
          @foreach ($category as $key => $item)
          <li class="nav-item">
            <a class="nav-link {{ $key==0?'active':'' }}" data-bs-toggle="pill" href="#product{{ $item->id }}">{{ $item->name }}</a>
          </li>
          @endforeach
        </ul>
      </div>
      <div class="tab-content d-flex" style="overflow-x: scroll; width: 100%;">
        @foreach ($category as $key => $item_category)
        <div class="container tab-pane {{ $key==0?'active':'' }}" id="product{{ $item_category->id }}"><br>
          <div class="d-flex justify-content-start gap-2">
          @foreach ($item_category->products as $item)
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
        @endforeach
      </div>
        {{-- @foreach ($recommend as $item)
        <a href="{{ route('detail-product', Crypt::encrypt($item->id)) }}" style="text-decoration: none; color: black;">
            <div class="card" style="width:340px;border: solid;">
                <img class="card-img-top border-3" style="height: 300px" src="{{ asset('storage/img-product/'.$item->image) }}" alt="Card image">
                <div class="card-body">
                  <h4 class="card-title">{{ $item->name }}</h4>
                  <label for="" class="p-1 text-dark rounded">IDR {{ number_format($item->price,0,",",".") }}</label>
                </div>
            </div>
        </a>
        @endforeach --}}
    </div>
    <hr>
    <h5>Recommend Menu</h5>
    <div class="d-flex gap-2 justify-content-center">
      @foreach ($product as $item)
      <div class="card" style="width: 250px;">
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
    <hr>
    <h5>New Menu</h5>
    <div class="d-flex gap-2 justify-content-center" style="overflow-x: scroll; width: 100%; ">
      @foreach ($new as $item)
      <div class="d-flex">
        <div class="card" style="width: 250px;">
          <img class="card-img-top border-3" style="height: 230px" src="{{ asset('storage/img-product/'.$item->image) }}" alt="Card image">
          <div class="card-body d-flex justify-content-between">
            <h4 class="card-title">{{ $item->name }}</h4>
            <label for="" class="p-1 text-dark rounded">Rp {{ number_format($item->price,0,",",".") }}</label>
          </div>
          <hr>
          <a href="{{ route('detail-product', Crypt::encrypt($item->id)) }}" class="btn btn-dark" style="text-decoration: none; color: orange;">Info</a>
          <a href="/cart/{{ Crypt::encrypt($item->id) }}" class="btn btn-warning text-decoration-none">Keranjang</a>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>
@endsection
