@extends('layouts.app')
@section('title', 'Edit Commission Product')

@section('content')
<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">
        Edit Commission Product
        <small class="tw-text-sm md:tw-text-base tw-text-gray-700 tw-font-semibold">
            Update product details
        </small>
    </h1>
</section>

<section class="content no-print">
    <div class="row">
        <div class="col-md-12">
            @component('components.widget', ['class' => 'box-primary', 'title' => 'Product Details'])
                <form action="{{ action([\App\Http\Controllers\CommissionProductController::class, 'update'], [$cp->id]) }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Seller *</label>
                                <select name="seller_id" class="form-control select2" required>
                                    @foreach($sellers as $id => $name)
                                        <option value="{{ $id }}" {{ $cp->seller_id == $id ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Product *</label>
                                <select name="product_id" id="product_id" class="form-control select2" required>
                                    @foreach($products as $p)
                                        <option value="{{ $p['id'] }}"
                                                data-price="{{ $p['price'] }}"
                                                {{ $cp->product_id == $p['id'] ? 'selected' : '' }}>
                                            {{ $p['name'] }} — ({{ number_format($p['price'], 2) }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Changing the product updates the Price field.</small>
                            </div>

                            <div class="form-group">
                                <label>Price</label>
                                <input type="number" name="price" id="price" value="{{ $cp->price }}" class="form-control" step="0.01">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Commission % *</label>
                                <input type="number" name="commission_percent" value="{{ $cp->commission_percent }}" class="form-control" step="0.01" min="0" max="100" required>
                            </div>

                            <div class="form-group">
                                <label>Status</label>
                                <select name="is_active" class="form-control">
                                    <option value="1" {{ $cp->is_active ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ !$cp->is_active ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ $cp->description }}</textarea>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h4 style="margin-bottom: 12px;"><i class="fa fa-video"></i> Add More Videos (Optional)</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Upload Video from Laptop</label>
                                <input type="file" name="video_file" class="form-control" accept="video/*">
                                <small class="text-muted">Allowed: mp4, webm, mov, avi, mkv — max 50 MB</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>OR Paste Video URL (YouTube / Vimeo)</label>
                                <input type="url" name="video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Video Title</label>
                                <input type="text" name="video_title" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 10px;">
                        <div class="col-md-12 text-right">
                            <button type="submit" class="tw-dw-btn tw-dw-btn-primary tw-dw-btn-sm">
                                <i class="fa fa-save"></i> Update Product
                            </button>
                            <a href="{{ action([\App\Http\Controllers\CommissionProductController::class, 'index']) }}"
                               class="tw-dw-btn tw-dw-btn-outline tw-dw-btn-sm">Cancel</a>
                        </div>
                    </div>
                </form>
            @endcomponent
        </div>
    </div>
</section>
@endsection

@section('javascript')
<script>
$(document).ready(function () {
    $('.select2').select2();

    $('#product_id').on('change', function () {
        var $opt  = $(this).find(':selected');
        var price = $opt.data('price');
        if (price !== undefined && price !== '') {
            $('#price').val(price);
        } else {
            var pid = $(this).val();
            if (pid) {
                $.get('{{ url('commission-products/price') }}/' + pid, function (res) {
                    if (res && res.price !== undefined) {
                        $('#price').val(res.price);
                    }
                });
            }
        }
    });
});
</script>
@endsection