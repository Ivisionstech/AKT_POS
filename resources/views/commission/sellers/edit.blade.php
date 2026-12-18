@extends('layouts.app')
@section('title', 'Edit Commission Seller')

@section('content')
<section class="content">
    <div class="row">
        <div class="col-md-6">
            <div class="box box-primary">
                <div class="box-header"><h3 class="box-title">Edit Seller</h3></div>
                <div class="box-body">
                    <form action="{{ action([\App\Http\Controllers\CommissionSellerController::class, 'update'], [$seller->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Name *</label>
                            <input type="text" name="name" value="{{ $seller->name }}" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" value="{{ $seller->phone }}" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ $seller->email }}" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Commission % *</label>
                            <input type="number" name="commission_percent" value="{{ $seller->commission_percent }}" class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="is_active" class="form-control">
                                <option value="1" {{ $seller->is_active ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ !$seller->is_active ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Note</label>
                            <textarea name="note" class="form-control" rows="3">{{ $seller->note }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Seller</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection