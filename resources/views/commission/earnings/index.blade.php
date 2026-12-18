@extends('layouts.app')
@section('title', 'Commission Earnings')

@section('content')
<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">
        Commission Earnings & Sales
        <small class="tw-text-sm md:tw-text-base tw-text-gray-700 tw-font-semibold">
            Track how much each affiliate sold and earned
        </small>
    </h1>
</section>

<section class="content no-print">
    @component('components.widget', ['class' => 'box-primary', 'title' => 'All Agents — Sales & Commission Summary'])
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="earnings_table" style="width:100%;">
                <thead>
                    <tr>
                        <th>Agent</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Commission %</th>
                        <th>Qty Sold</th>
                        <th>Sales Amount</th>
                        <th>Commission Earned</th>
                        <th>Paid</th>
                        <th>Pending</th>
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
    $('#earnings_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ action([\App\Http\Controllers\CommissionEarningController::class, 'index']) }}',
        columns: [
            { data: 'name', name: 'commission_sellers.name' },
            { data: 'phone', name: 'commission_sellers.phone' },
            { data: 'email', name: 'commission_sellers.email' },
            { data: 'commission_percent', name: 'commission_sellers.commission_percent' },
            { data: 'total_qty', name: 'total_qty', searchable: false },
            { data: 'total_sale', name: 'total_sale', searchable: false },
            { data: 'total_commission', name: 'total_commission', searchable: false },
            { data: 'paid', name: 'paid', searchable: false },
            { data: 'pending', name: 'pending', searchable: false },
            { data: 'is_active', name: 'commission_sellers.is_active', searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });
});
</script>
@endsection