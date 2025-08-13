@extends('template')
@section('content')
<div class="container" style="margin-bottom: 6%;">
    <div class="container mt-4 mb-4 bg-light rounded">
        <div class="d-flex flex-column justify-content-center pb-3 pt-2">
            <h5>Cart</h5>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Image</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total = 0;
                    @endphp
                    @foreach ($cart as $item)
                    <form action="/cart/update/{{ Crypt::encrypt($item->id) }}" method="post">
                    @csrf
                    <tr>
                        @php
                            $prod = $item->quantity * $item->product->price;
                        @endphp
                        <td>{{ $loop->iteration }}</td>
                        <td><img src="{{ asset('storage/img-product/'.$item->product->image) }}" alt="" style="height: 140px; width: 140px;"></td>
                        <td>{{ $item->product->name }}</td>
                        <td>Rp {{ number_format($item->product->price,0,",",".") }}</td>
                        <td>
                            <input type="text" name="quantity" value="{{ $item->quantity }}" min="1" type="number">
                        </td>
                        <td>Rp {{ number_format($prod,0,",",".") }}</td>
                        <td >
                            <a href="{{ route('del.cart', Crypt::encrypt($item->id)) }}" class="btn btn-dark text-warning" style="width: 100%" onclick="return confirm('Hapus dari keranjang?')">Hapus</a>
                            <hr>
                            <input type="submit" value="Ubah jumlah" class="btn btn-warning" style="width: 100%">
                        </td>
                    </tr>
                    </form>
                    @php
                        $total = $total + ($item->quantity * $item->product->price);
                    @endphp
                    @endforeach
                </tbody>
            </table>
            <div class="bg bg-secondary p-3 rounded">
                <div class="d-flex justify-content-between">
                    <div class="text-end">
                        <h5>Subtotal: </h5>
                    </div>
                    <div class="text-start text-warning">
                        <h5>Rp {{ number_format($total,0,",",".") }}</h5>
                    </div>
                </div>
                <div class="row">
                    <a href="{{ route('checkout') }}" class="btn btn-warning">Checkout</a>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="w-100">
        <div class="">
            <a href="/" class="btn btn-dark text-warning">Lanjut belanja</a>
        </div>
    </div>
</div>
@endsection
