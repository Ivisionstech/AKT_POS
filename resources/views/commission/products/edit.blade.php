@extends('layouts.app')
@section('title', 'Edit Commission Product')

@section('content')
<style>
    .cp-btn { display:inline-flex;align-items:center;gap:6px;border:none;border-radius:10px;height:40px;padding:0 18px;font-weight:600;font-size:13px;cursor:pointer;text-decoration:none; }
    .cp-btn-blue { background:#1e3a6e;color:#fff !important; }
    .cp-btn-blue:hover { background:#142a52; }
    .cp-btn-outline { background:#fff;color:#1e3a6e;border:1px solid #c7d9f0; }
    .cp-image-preview { display:flex;flex-wrap:wrap;gap:10px;margin-top:10px; }
    .cp-image-preview img { width:100px;height:100px;object-fit:cover;border-radius:10px;border:1px solid #c7d9f0; }
</style>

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
                                <label>Product *</label>
                                <select name="product_id" id="product_id" class="form-control select2" required>
                                    @foreach($products as $p)
                                        <option value="{{ $p['id'] }}" data-price="{{ $p['price'] }}"
                                                {{ $cp->product_id == $p['id'] ? 'selected' : '' }}>
                                            {{ $p['name'] }} — ({{ number_format($p['price'], 2) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Price</label>
                                <input type="number" name="price" id="price" value="{{ $cp->price }}" class="form-control" step="0.01">
                            </div>

                            <div class="form-group">
                                <label>Commission PKR *</label>
                                <input type="number" name="commission_amount" value="{{ $cp->commission_amount }}" class="form-control" step="0.01" min="0" required>
                            </div>
                        </div>

                        <div class="col-md-6">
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
                    <h4 style="margin-bottom:12px;"><i class="fa fa-image"></i> Product Images</h4>
                    @if($cp->images->count() > 0)
                        <div class="cp-image-preview" style="margin-bottom:10px;">
                            @foreach($cp->images as $img)
                                <img src="{{ asset($img->image_path) }}">
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="images[]" id="images_input" class="form-control" accept="image/*" multiple>
                    <small class="text-muted">Add more images (up to 5 total) — old images remain</small>
                    <div class="cp-image-preview" id="image_preview"></div>

                    <hr>
                    <h4 style="margin-bottom:12px;"><i class="fa fa-video"></i> Add More Videos (Optional)</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Upload Video</label>
                                <input type="file" name="video_file" class="form-control" accept="video/*">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>OR Video URL</label>
                                <input type="url" name="video_url" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Video Title</label>
                                <input type="text" name="video_title" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="row" style="margin-top:10px;">
                        <div class="col-md-12 text-right">
                            <button type="submit" class="cp-btn cp-btn-blue">
                                <i class="fa fa-save"></i> Update Product
                            </button>
                            <a href="{{ action([\App\Http\Controllers\CommissionProductController::class, 'index']) }}"
                               class="cp-btn cp-btn-outline">Cancel</a>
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
        var price = $(this).find(':selected').data('price');
        if (price !== undefined) $('#price').val(price);
    });

    $('#images_input').on('change', function () {
        $('#image_preview').empty();
        var files = this.files;
        if (files.length > 5) { alert('Max 5 images.'); this.value = ''; return; }
        for (var i = 0; i < files.length; i++) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#image_preview').append('<img src="' + e.target.result + '">');
            };
            reader.readAsDataURL(files[i]);
        }
    });
});
</script>
@endsection