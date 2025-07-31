@extends('admin.admtemp')
@section('admin')
    <div class="container mt-5 mb-4">
        <div class="container bg bg-light rounded" style="margin-bottom: 6%; height: 530px; overflow-y: scroll; overflow-x: hidden;">
            <h4>Data Invoice</h4>
            @foreach ($invoice as $item)
            <form action="/admin/invoice/{{ Crypt::encrypt($item->no_invoice) }}" method="post">
                @csrf
                <div class="bg-light p-2 mt-2 rounded" style="height: fit-content; width: 100%;">
                    <div class="d-flex justify-content-start">
                        <div class="me-2">
                            <img src="{{ asset('storage/proof-payment/'.$item->proof_payment) }}" style="width: 100px; height: 100px;" alt="">
                        </div>
                        <div class="d-flex flex-column">
                            <span>No Invoice : {{ $item->no_invoice }}</span>
                            <span>Masa Berlaku : {{ $item->expired_date }}</span>
                            <span class="d-flex">
                                <select name="status" id="status" class="form-control">
                                    <option value="0" {{ $item->status == 0 ? 'selected' : '' }}>Belum Bayar</option>
                                    <option value="1" {{ $item->status == 1 ? 'selected' : '' }}>Sudah Bayar</option>
                                </select>
                                <input type="submit" value="Ubah status" name="ubah" class="btn btn-warning btn-sm">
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
            </form>
            @endforeach
        </div>
    </div>
@endsection
