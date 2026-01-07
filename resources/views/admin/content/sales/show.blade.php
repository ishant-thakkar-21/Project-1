@extends('admin.layouts.app')

@section('content')
<style>
    .table td,
    .table th {
        padding: 8px 8px !important;
    }
    .card-header {
        padding-top: 0.25rem;
        padding-bottom: 0.25rem;
    }
</style>
<div class="container-xxl py-4">

    {{-- SALE HEADER --}}
    <div class="card shadow-sm border-0 rounded-4 mb-4">

        {{-- Page Header --}}
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                <i class="ti ti-receipt text-primary"></i>
                Sale Details
            </h5>

            {{-- GRAND TOTAL --}}
            <span class="fw-bold text-success fs-5">
                ₹ {{ number_format($sale->total_amount,2) }}
            </span>
        </div>

        {{-- Header Body --}}
        <div class="card-body mt-2" style="padding-bottom: 8px;">
            <div class="row g-3">
                <div class="col-md-3">
                    <span class="text-muted">Date</span><br>
                    <b>{{ date('d-m-Y', strtotime($sale->date)) }}</b>
                </div>
                <div class="col-md-4">
                    <span class="text-muted">Customer</span><br>
                    <b>{{ $sale->customer_name }}</b>
                </div>
                <div class="col-md-3">
                    <span class="text-muted">Mobile</span><br>
                    <b>{{ $sale->mobile ?? '-' }}</b>
                </div>
                <div class="col-md-2">
                    <span class="text-muted">Total Qty</span><br>
                    <b>{{ $sale->total_qty }}</b>
                </div>
            </div>
        </div>

    </div>

    @php
        $products = $sale->items->where('category','product');
        $parts    = $sale->items->where('category','part');
        $devices  = $sale->items->where('category','device');
    @endphp

    {{-- ================= PRODUCTS ================= --}}
    @if($products->count())
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold border-bottom d-flex align-items-center gap-2">
            <i class="ti ti-box text-success"></i>
            <span>Products</span>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Code</th>
                        <th>Product Name</th>
                        <th>Description</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $i => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->code_id }}</td>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->description ?? '-' }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>{{ number_format($item->price,2) }}</td>
                        <td>{{ number_format($item->total,2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ================= PARTS ================= --}}
    @if($parts->count())
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold border-bottom d-flex align-items-center gap-2">
            <i class="ti ti-tool text-warning"></i>
            <span>Parts</span>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Code</th>
                        <th>Part Name</th>
                        <th>Description</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($parts as $i => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->code_id }}</td>
                        <td>{{ $item->part_name }}</td>
                        <td>{{ $item->description ?? '-' }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>{{ number_format($item->price,2) }}</td>
                        <td>{{ number_format($item->total,2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ================= DEVICES ================= --}}
    @if($devices->count())
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold border-bottom d-flex align-items-center gap-2">
            <i class="ti ti-device-mobile text-primary"></i>
            <span>Devices</span>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Model</th>
                        <th>IMEI</th>
                        <th>Storage</th>
                        <th>Color</th>
                        <th>Condition</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($devices as $item)
                    @php
                        $inv = \App\Models\InventoryEntry::where('imei', $item->imei)->first();
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ optional($item->model)->value }}</td>
                        <td>{{ $item->imei }}</td>
                        <td>{{ optional($inv?->storage)->value ?? '-' }}</td>
                        <td>{{ optional($inv?->color)->value ?? '-' }}</td>
                        <td>{{ optional($inv?->condition)->value ?? '-' }}</td>
                        <td>{{ number_format($item->price,2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
