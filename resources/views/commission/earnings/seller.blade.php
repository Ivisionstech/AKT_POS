@extends('layouts.app')
@section('title', 'Agent Sales — ' . $seller->name)

@section('content')
<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">
        {{ $seller->name }} — Sales & Commission
        <small class="tw-text-sm md:tw-text-base tw-text-gray-700 tw-font-semibold">
            All products sold by this agent
        </small>
    </h1>
</section>

<section class="content no-print">

    <div class="row">
        <div class="col-md-3">
            <div class="info-box bg-light">
                <span class="info-box-icon bg-blue"><i class="fa fa-shopping-cart"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Qty Sold</span>
                    <span class="info-box-number">{{ number_format($summary->total_qty, 2) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-light">
                <span class="info-box-icon bg-green"><i class="fa fa-money"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Sales Amount</span>
                    <span class="info-box-number">{{ number_format($summary->total_sale, 2) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-light">
                <span class="info-box-icon bg-yellow"><i class="fa fa-percent"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Commission Earned</span>
                    <span class="info-box-number">{{ number_format($summary->total_commission, 2) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-light">
                <span class="info-box-icon bg-red"><i class="fa fa-hourglass-half"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Pending</span>
                    <span class="info-box-number">{{ number_format($summary->pending, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    @component('components.widget', ['class' => 'box-primary', 'title' => 'Product Sales by ' . $seller->name])
        <a href="{{ action([\App\Http\Controllers\CommissionEarningController::class, 'markAllPaid'], [$seller->id]) }}"
           onclick="return confirm('Mark ALL pending earnings as paid?');"
           class="tw-dw-btn tw-dw-btn-primary tw-dw-btn-sm pull-right">
            <i class="fa fa-check"></i> Mark All Paid
        </a>
        <a href="{{ action([\App\Http\Controllers\CommissionEarningController::class, 'index']) }}"
           class="tw-dw-btn tw-dw-btn-outline tw-dw-btn-sm">
            <i class="fa fa-arrow-left"></i> Back
        </a>

        <div class="table-responsive" style="margin-top: 15px;">
            <table class="table table-bordered table-striped" id="seller_earnings_table" style="width:100%;">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Invoice</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Sale Amount</th>
                        <th>Comm %</th>
                        <th>Commission</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    @endcomponent

</section>
@endsection

@section('javascript')
<script>
$(document).ready(function() {

    var tbl = $('#seller_earnings_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ action([\App\Http\Controllers\CommissionEarningController::class, 'showSeller'], [$seller->id]) }}',
        columns: [
            { data: 'transaction_date', name: 'transactions.transaction_date' },
            { data: 'invoice_no', name: 'transactions.invoice_no' },
            { data: 'product_name', name: 'products.name' },
            { data: 'qty', name: 'qty' },
            { data: 'unit_price', name: 'unit_price' },
            { data: 'sale_amount', name: 'sale_amount' },
            { data: 'commission_percent', name: 'commission_percent' },
            { data: 'commission_amount', name: 'commission_amount' },
            { data: 'status', name: 'status' },
            { data: 'toggle_paid', name: 'toggle_paid', orderable: false, searchable: false }
        ]
    });

    // Mark single paid
    $(document).on('click', '.mark_paid', function () {
        $.get($(this).data('href'), function (res) {
            toastr.success(res.msg);
            tbl.ajax.reload();
        });
    });

    // Mark single pending
    $(document).on('click', '.mark_pending', function () {
        $.get($(this).data('href'), function (res) {
            toastr.success(res.msg);
            tbl.ajax.reload();
        });
    });
});
</script>
@endsection