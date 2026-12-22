@extends('layouts.app')
@section('title', 'Add Commission Agent')

@section('content')
<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">
        Add Commission Agent
        <small class="tw-text-sm md:tw-text-base tw-text-gray-700 tw-font-semibold">
            Create a new affiliate / commission agent
        </small>
    </h1>
</section>

<section class="content no-print">
    <div class="row">
        <div class="col-md-12">
            @component('components.widget', ['class' => 'box-primary', 'title' => 'Agent Details'])
                <form action="{{ action([\App\Http\Controllers\CommissionSellerController::class, 'store']) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Status</label>
                                <select name="is_active" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Note</label>
                                <textarea name="note" class="form-control" rows="4"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 10px;">
                        <div class="col-md-12 text-right">
                            <button type="submit" class="tw-dw-btn tw-dw-btn-primary tw-dw-btn-sm">
                                <i class="fa fa-save"></i> Save Agent
                            </button>
                            <a href="{{ action([\App\Http\Controllers\CommissionSellerController::class, 'index']) }}"
                               class="tw-dw-btn tw-dw-btn-outline tw-dw-btn-sm">
                                Cancel
                            </a>
                        </div>
                    </div>
                </form>
            @endcomponent
        </div>
    </div>
</section>
@endsection