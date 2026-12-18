@extends('layouts.app')
@section('title', 'Commission Agents')

@section('content')
<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">
        Commission Agents
        <small class="tw-text-sm md:tw-text-base tw-text-gray-700 tw-font-semibold">
            Manage affiliate / commission agents
        </small>
    </h1>
</section>

<section class="content no-print">
    @component('components.widget', ['class' => 'box-primary', 'title' => 'All Commission Agents'])
        @can('commission.create')
            <a href="{{ action([\App\Http\Controllers\CommissionSellerController::class, 'create']) }}"
               class="tw-dw-btn tw-dw-btn-primary tw-dw-btn-sm pull-right">
                <i class="fa fa-plus"></i> Add Agent
            </a>
        @endcan

        <div class="table-responsive" style="margin-top: 15px;">
            <table class="table table-bordered table-striped" id="sellers_table" style="width:100%;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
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
    $('#sellers_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ action([\App\Http\Controllers\CommissionSellerController::class, 'index']) }}',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'phone', name: 'phone' },
            { data: 'email', name: 'email' },
            { data: 'is_active', name: 'is_active' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    $(document).on('click', '.delete_seller', function() {
        if (confirm('Delete this agent?')) {
            $.ajax({
                url: $(this).data('href'),
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(res) {
                    toastr.success(res.msg || 'Deleted');
                    $('#sellers_table').DataTable().ajax.reload();
                }
            });
        }
    });
});
</script>
@endsection