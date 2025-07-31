@extends('template')
@section('content')
    <div class="container mt-4 mb-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Invoice</h4>
                    </div>
                    <div class="card-body">
                    <form action="/payment/update/{{ Crypt::encrypt($invoice->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <h4>Perincian</h4>
                                <hr>
                                <label for="">Tanggal pesanan</label>
                                <div class="border p-2">{{ date('d-m-Y', strtotime($invoice->created_at)) }}</div>
                                <label for="">No HP</label>
                                <div class="border p-2">{{ date('d-m-Y', strtotime($invoice->expired_date)) }}</div>
                                <label for="proof">Bukti</label>
                                <div class="border p-2">
                                    <input type="file" name="proof_payment" id="proof" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h4>Order Details</h4>
                                <hr>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total = 0;
                                        @endphp
                                        @foreach ($invoice->invoicedetail as $item)
                                            <tr>
                                                <td>{{ $item->product->name }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>Rp. {{ $item->price }}</td>
                                            </tr>
                                            @php
                                                $total = $total + $item->quantity * $item->price;
                                                $qtotal = $total * $item->quantity;
                                            @endphp
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row  mt-3">
                            <div class="col-md-12">
                                <h4>Total</h4>
                                <hr>
                                <div class="d-flex border p-2">
                                    <div class="">Rp. {{ $total }}</div>
                                </div>
                            </div>
                        </div>
                        <hr class="mb-2">
                        <div class="row">
                            <button type="submit" class="btn btn-dark">Kirim ulang</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection