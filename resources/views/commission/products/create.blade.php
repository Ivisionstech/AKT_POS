@extends('layouts.app')
@section('title', 'Add Commission Product')

@section('content')
<style>
    .cp-btn { display:inline-flex;align-items:center;gap:6px;border:none;border-radius:10px;height:40px;padding:0 18px;font-weight:600;font-size:13px;cursor:pointer;text-decoration:none;transition:all .15s; }
    .cp-btn-blue { background:#1e3a6e;color:#fff !important; }
    .cp-btn-blue:hover { background:#142a52; }
    .cp-btn-outline { background:#fff;color:#1e3a6e;border:1px solid #c7d9f0; }
    .cp-btn-outline:hover { background:#eef4fb; }
    .cp-image-preview { display:flex;flex-wrap:wrap;gap:10px;margin-top:10px; }
    .cp-image-preview img { width:100px;height:100px;object-fit:cover;border-radius:10px;border:1px solid #c7d9f0; }
</style>

<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">
        Add Commission Product
        <small class="tw-text-sm md:tw-text-base tw-text-gray-700 tw-font-semibold">
            Select a product — price auto-fills
        </small>
    </h1>
</section>

<section class="content no-print">
    <div class="row">
        <div class="col-md-12">
            @component('components.widget', ['class' => 'box-primary', 'title' => 'Product Details'])
                <form action="{{ action([\App\Http\Controllers\CommissionProductController::class, 'store']) }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Product *</label>
                                <select name="product_id" id="product_id" class="form-control select2" required>
                                    <option value="">-- Search & Select Product --</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p['id'] }}" data-price="{{ $p['price'] }}">
                                            {{ $p['name'] }} — ({{ number_format($p['price'], 2) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Price (auto-filled)</label>
                                <input type="number" name="price" id="price" class="form-control" step="0.01">
                            </div>

                            <div class="form-group">
                                <label>Commission PKR *</label>
                                <input type="number" name="commission_amount" class="form-control" step="0.01" min="0" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="is_active" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h4 style="margin-bottom:12px;"><i class="fa fa-image"></i> Product Images (3–5 recommended)</h4>
                    <div class="row">
                        <div class="col-md-12">
                            <input type="file" name="images[]" id="images_input" class="form-control" accept="image/*" multiple>
                            <small class="text-muted">Upload up to 5 images — jpg, jpeg, png, webp, gif (5 MB each)</small>
                            <div class="cp-image-preview" id="image_preview"></div>
                        </div>
                    </div>

                    <hr>
                    <h4 style="margin-bottom:12px;"><i class="fa fa-video"></i> Product Video (Optional)</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Upload Video</label>
                                <input type="file" name="video_file" class="form-control" accept="video/*">
                                <small class="text-muted">mp4, webm, mov, avi, mkv — max 50 MB</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>OR Video URL</label>
                                <input type="url" name="video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Video Title</label>
                                <input type="text" name="video_title" class="form-control" placeholder="e.g. Product demo">
                            </div>
                        </div>
                    </div>

                    <div class="row" style="margin-top:10px;">
                        <div class="col-md-12 text-right">
                            <button type="submit" class="cp-btn cp-btn-blue">
                                <i class="fa fa-save"></i> Save Product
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