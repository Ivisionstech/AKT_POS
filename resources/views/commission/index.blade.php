@extends('layouts.app')

@section('title', 'Commission')

@section('content')
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <h1>Commission</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @component('components.widget', ['class' => 'box-primary'])
                <table class="table table-bordered" id="commission_table" style="width:100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Contact</th>
                            <th>Invoice No</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Value</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            @endcomponent
        </div>
    </div>
</section>
@endsection

@section('javascript')
<script>
$(document).ready(function() {
    $('#commission_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ action([\App\Http\Controllers\CommissionController::class, 'index']) }}',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'user_name', name: 'users.username' },
            { data: 'contact_name', name: 'contacts.name' },
            { data: 'invoice_no', name: 'transactions.invoice_no' },
            { data: 'commission_type', name: 'commission_type' },
            { data: 'amount', name: 'amount' },
            { data: 'commission_value', name: 'commission_value' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    $(document).on('click', '.delete_commission', function() {
        if (confirm('Are you sure?')) {
            $.ajax({
                url: $(this).data('href'),
                method: 'DELETE',
                success: function(res) {
                    toastr.success(res.msg);
                    $('#commission_table').DataTable().ajax.reload();
                }
            });
        }
    });
});
</script>
@endsection