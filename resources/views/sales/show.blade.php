@extends('layouts.app')
@section('title', 'Sale #' . $sale->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Sale #{{ $sale->id }} — {{ $sale->customer_label }}</h4>
    <div> 
 <button id="{{ $sale->id }}" class="btn btn-outline-secondary btn-sm print-sale"><i class="bi bi-printer me-1"></i>Print</button>  
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                
                <table class="table table-sm mb-0">
                    <tr><th>Customer</th>
                    
                    <th>Phone</th>
                   
                    <th>Date</th>
                    <th>Payment Mode</th>
                    <th>Discount</th>
                    <th>Total</th>
                    <th>Paid</th>
                    <th>Due</th>
               
                    </tr>
                    <tr>
                        <td>{{ $sale->customer_label }}</td>
                        @if($sale->customer)
                        <td>{{ $sale->customer->phone ?? '—' }}</td>
                         @endif
                         <td>{{ $sale->date->format('d M Y') }}</td>
                         <td>{{ ucfirst($sale->payment_mode) }}</td>
                         <td>₹{{ number_format($sale->discount, 2) }}</td>
                         <td><strong>₹{{ number_format($sale->total_amount, 2) }}</strong></td>
                         <td class="{{ $sale->due_amount > 0 ? 'text-danger fw-bold' : 'text-success' }}">₹{{ number_format($sale->due_amount, 2) }}</td>
                        

                    </tr>
                   
                </table>
            </div>
        </div>
    </div>


    
</div>

<!-- Items Sold -->
<h6 class="mb-2">Items Sold</h6>
<div class="card mb-3">
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr><th>IMEI</th><th>Brand / Model</th><th>Variant</th><th>Color</th><th class="text-end">Price</th></tr>
            </thead>
            <tbody>
                @foreach($sale->saleItems as $si)
                <tr>
                    <td class="font-monospace">{{ $si->stockItem->imei1 }}</td>
                    <td>{{ $si->stockItem->brand }} {{ $si->stockItem->model }}</td>
                    <td>{{ $si->stockItem->variant }}</td>
                    <td>{{ $si->stockItem->color }}</td>
                    <td class="text-end">₹{{ number_format($si->selling_price, 2) }}</td>
                </tr>
                @endforeach
                @if($sale->discount > 0)
                <tr class="table-light">
                    <td colspan="4" class="text-end text-muted">Discount</td>
                    <td class="text-end text-success">— ₹{{ number_format($sale->discount, 2) }}</td>
                </tr>
                @endif
                <tr class="table-light fw-bold">
                    <td colspan="4" class="text-end">Total</td>
                    <td class="text-end">₹{{ number_format($sale->total_amount, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Payment History -->
@if($sale->payments->count())
<h6 class="mb-2">Payment History</h6>
<div class="card">
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light">
                <tr><th>Date</th><th>Amount</th><th>Mode</th><th>Notes</th></tr>
            </thead>
            <tbody>
                @foreach($sale->payments as $pmt)
                <tr>
                    <td>{{ $pmt->date->format('d M Y') }}</td>
                    <td>₹{{ number_format($pmt->amount, 2) }}</td>
                    <td>{{ ucfirst(str_replace('_',' ',$pmt->mode)) }}</td>
                    <td>{{ $pmt->notes ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
<script>
    $(document).ready(function() {
         var csrfToken = "{{ csrf_token() }}";
        $('.print-sale').on('click', function() {
            var saleId = $(this).attr('id');
            $.ajax({
                type: "POST",
                url: "{{ url('print-sale') }}",
                headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                },
                data: {
                    _token: csrfToken,
                    saleId: saleId,
                },
                dataType: "html",
                success: function (response,textStatus,xhr) {
                    if(xhr.status === 200) {
                       /*  $('.dealerModalData').html(response);
                        var dealerModalEl = document.getElementById('dealerModal');
                        if (dealerModalEl) {
                            var dealerModal = new bootstrap.Modal(dealerModalEl);
                            dealerModal.show();
                        } */
                    } else {
                        showtoast('Something went wrong.','now','tdanger', 5000);
                    }
                },
                error: function (err) {
                    if(err.status == 422) {
                        showlaravelerrors(err.responseText);
                        $('.extend-configuration-confirm').attr('disabled',false);
                    }
                }
            });
        });
    });
</script>
@endsection
