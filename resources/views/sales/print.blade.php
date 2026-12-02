{{-- resources/views/pdf/sale-invoice.blade.php --}}
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #000; }
    .title { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 8px; }
    .shop-name { text-align: center; font-size: 22px; font-weight: bold; letter-spacing: 2px; }
    .shop-addr { text-align: center; font-size: 11px; margin-bottom: 6px; }
    .top-row td { border: 1px solid #000; padding: 4px 6px; }
    table { width: 100%; border-collapse: collapse; }
    .items th, .items td { border: 1px solid #000; padding: 4px 6px; }
    .items th { background: #f2f2f2; text-align: center; }
    .text-end { text-align: right; }
    .text-center { text-align: center; }
    .no-border td { border: none; padding: 4px 6px; }
    .box { border: 1px solid #000; }
    .terms { font-size: 9px; margin-top: 10px; line-height: 1.4; }
    .sign-row { margin-top: 40px; }
.border {
    border: 1px solid;
    border-radius: 4px;
    padding: 10px;
}
</style>
</head>
<body>

<div class="title">TAX INVOICE</div>

<div class="card border" style="border-width: 1px;">
    <div class="card-body">
        <div class="row">
            <div class="col-6">
                <strong>GSTIN :</strong> {{ $shop->gst_number ?? '—' }}
            </div>
            <div class="col-6 text-end">
                <strong>Cell :</strong> {{ $shop->phone ?? '—' }}
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="shop-name">{{ $shop->shop_name ?? 'SHOP NAME' }}</div>
                <div class="shop-addr">{{ $shop->address_line1 ?? '' }}</div>
                <div class="shop-addr">{{ $shop->address_line2 ?? '' }}</div>
            </div>
        </div>
    </div>
</div>
<table class="box no-border" style="margin-top:6px;">
    <tr>
        <td style="width:65%; vertical-align:top;">
            <strong>Buyer :</strong> M/s. {{ $sale->customer_label }}<br>
            {{ $sale->customer->address ?? '' }}<br>
            @if($sale->customer)
                Contact : {{ $sale->customer->phone ?? '—' }}
            @endif
        </td>
        <td style="width:35%; vertical-align:top;">
            Invoice No : {{ $sale->invoice_no ?? ('A-' . str_pad($sale->id, 3, '0', STR_PAD_LEFT)) }}<br>
            Date : {{ $sale->date->format('d-m-Y') }}
        </td>
    </tr>
</table>

<table class="items" style="margin-top:6px;">
    <thead>
        <tr>
            <th>S.No</th>
            <th>Product Description</th>
            <th>HSNC</th>
            <th>Qty</th>
            <th>Rate</th>
            <th>Taxable value</th>
            <th colspan="2">CGST</th>
            <th colspan="2">SGST</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
    @php $grandTotal = 0; @endphp
    @foreach($sale->saleItems as $i => $si)
        @php
            $taxRate = 0.18; // adjust to your actual GST rate
            $taxable = round($si->selling_price / (1 + $taxRate), 2);
            $cgst = round($taxable * ($taxRate / 2), 2);
            $sgst = $cgst;
            $grandTotal += $si->selling_price;
        @endphp
        <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td>
                {{ ucfirst($si->stockItem->brand) }} {{ ucfirst($si->stockItem->model) }} {{ $si->stockItem->variant }}<br>
            </td>
            <td></td>
            <td class="text-center">1</td>
            <td class="text-end">{{ number_format($taxable, 2) }}</td>
            <td class="text-end">{{ number_format($taxable, 2) }}</td>
            <td class="text-center">9%</td>
            <td class="text-end">{{ number_format($cgst, 2) }}</td>
            <td class="text-center">9%</td>
            <td class="text-end">{{ number_format($sgst, 2) }}</td>
            <td class="text-end">{{ number_format($si->selling_price, 2) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

@php
    $totalTaxable = round($grandTotal / 1.18, 2);
    $totalTax = $grandTotal - $totalTaxable;
    $totalCgst = round($totalTax / 2, 2);
    $totalSgst = $totalTax - $totalCgst;
@endphp

<table class="box no-border">
    <tr class="text-end" style="font-weight:bold;">
        <td>Subtotal</td>
        <td style="width:10%;" class="text-center">{{ $sale->saleItems->count() }}</td>
        <td style="width:15%;">{{ number_format($totalTaxable, 2) }}</td>
        <td style="width:15%;">{{ number_format($totalCgst, 2) }}</td>
        <td style="width:15%;">{{ number_format($totalSgst, 2) }}</td>
        <td style="width:12%;">{{ number_format($grandTotal, 2) }}</td>
    </tr>
</table>

<table class="box no-border" style="margin-top:2px;">
    <tr>
        <td style="width:65%;">
            Amount in words :<br> 
            Payment Mode : {{ ucfirst($sale->payment_mode) }}
        </td>
        <td style="width:35%; vertical-align:middle;" class="text-end">
            <strong>Net Amount &nbsp; ₹ {{ number_format($sale->total_amount, 2) }}</strong>
        </td>
    </tr>
</table>

<div class="terms">
    <strong>Terms & Conditions:</strong><br>
    1. One year warranty applies to phones purchased new.<br>
    2. Battery & charger carry six months warranty only.<br>
    3. Sold items cannot be returned or exchanged.
</div>

<table class="no-border sign-row" style="width:100%;">
    <tr>
        <td>Customer Sign</td>
        <td class="text-end">Authorized Signatory</td>
    </tr>
</table>

</body>
</html>