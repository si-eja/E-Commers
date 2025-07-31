@extends('template')
@section('content')
    <div class="container mt-4 mt-4" style="margin-bottom: 6%;">
        <div class="bg bg-secondary p-2 rounded">
            <h1>Invoice</h1>
            <hr>
            <div class="rounded" style="height: 530px; overflow-y: scroll;">
                @foreach ($invoice as $item)
                    <div class="bg-light p-2 mt-2 rounded" style="height: fit-content; width: 100%;">
                        <div class="d-flex justify-content-start">
                            <div class="me-2">
                                <img src="{{ asset('storage/proof-payment/'.$item->proof_payment) }}" style="width: 100px; height: 100px;" alt="">
                            </div>
                            <div class="d-flex flex-column">
                                <span>No Invoice : {{ $item->no_invoice }}</span>
                                <span>Masa Berlaku : {{ $item->expired_date }}</span>
                                <span>Status : 
                                    @if ($item->proof_payment == '-')
                                        {{ "Kirim bukti" }}
                                        <hr>
                                        <div class="d-flex ">
                                        </div>
                                        <a href="/payment/delete/{{ Crypt::encrypt($item->id) }}" class="btn btn-dark text-warning" style="width: 100%">Hapus</a>
                                    @else
                                        @if ($item->status == 0)
                                            {{ "Dalam proses" }}
                                        @else
                                            {{ "Sudah bayar" }}
                                        @endif
                                    @endif
                                </span>
                            </div>
                        </div>
                        <hr>
                        <h4>Detail Pesanan</h4>
                        <div style="height: 100px; width: 100%; overflow-y: scroll; overflow-x: hidden;">
                            <table class="table table-borderless">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Jumlah</th>
                                        <th>Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $prodTotal = 0;
                                    @endphp
                                    @foreach ($item->invoicedetail as $detail)
                                    @php
                                        $prod = $detail->quantity * $detail->product->price;
                                    @endphp
                                        <tr>
                                            <td>{{ $detail->product->name }}</td>
                                            <td>{{ $detail->quantity }}</td>
                                            <td>Rp {{ number_format($prod,0,",",".") }}</td>
                                        </tr>
                                    @php
                                        $prodTotal = $prodTotal + ($detail->quantity * $detail->product->price);
                                    @endphp
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex align-items-center bg-secondary rounded pt-1" style="width: 100%; height: 40px; padding-left: 3%;">
                            <h5>Subtotal : Rp {{ number_format($prodTotal,0,",",".") }}</h5>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <hr>
        <a href="/" class="btn btn-dark text-warning" style="width: 100%">Lanjut Belanja</a>
    </div>
@endsection