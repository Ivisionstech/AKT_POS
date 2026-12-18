@extends('layouts.app')
@section('title', 'Product Media')

@section('content')
<style>
    .cp-btn { display:inline-flex;align-items:center;gap:6px;border:none;border-radius:10px;height:40px;padding:0 18px;font-weight:600;font-size:13px;cursor:pointer;text-decoration:none; }
    .cp-btn-blue { background:#1e3a6e;color:#fff !important; }
    .cp-btn-blue:hover { background:#142a52; }
    .cp-btn-outline { background:#fff;color:#1e3a6e;border:1px solid #c7d9f0; }
    .cp-media-grid { display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px; }
    .cp-media-card { border:1px solid #dce8f7;border-radius:12px;overflow:hidden;background:#fff;box-shadow:0 2px 6px rgba(15,45,95,.05);display:flex;flex-direction:column; }
    .cp-media-thumb { width:100%;height:140px;background:#f4f8fe;display:flex;align-items:center;justify-content:center;overflow:hidden; }
    .cp-media-thumb img { width:100%;height:100%;object-fit:cover; }
    .cp-media-thumb video { width:100%;height:100%;object-fit:cover;background:#000; }
    .cp-media-body { padding:10px 12px;display:flex;flex-direction:column;gap:6px; }
    .cp-media-body form { display:inline; }
    .cp-small-link { font-size:12px;color:#1e3a6e;text-decoration:none;background:none;border:none;cursor:pointer;padding:0; }
    .cp-small-danger { color:#b91c1c; }
</style>

<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">
        Product Media
        <small class="tw-text-sm md:tw-text-base tw-text-gray-700 tw-font-semibold">
            {{ $cp->product->name ?? '' }} — Images &amp; Videos
        </small>
    </h1>
</section>

<section class="content no-print">
    <div style="margin-bottom:14px;">
        <a href="{{ action([\App\Http\Controllers\CommissionProductController::class, 'show'], [$cp->id]) }}" class="cp-btn cp-btn-outline"><i class="fa fa-eye"></i> View Product</a>
        <a href="{{ action([\App\Http\Controllers\CommissionProductController::class, 'index']) }}" class="cp-btn cp-btn-outline"><i class="fa fa-arrow-left"></i> Back to List</a>
    </div>

    {{-- IMAGES --}}
    @component('components.widget', ['class' => 'box-primary', 'title' => 'Product Images'])
        <form action="{{ route('commission-products.store-images', [$cp->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row" style="margin-bottom:14px;">
                <div class="col-md-8">
                    <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
                    <small class="text-muted">Upload up to 5 images (jpg, jpeg, png, webp, gif, 5 MB each)</small>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="cp-btn cp-btn-blue"><i class="fa fa-upload"></i> Upload Images</button>
                </div>
            </div>
        </form>

        @if($images->count() > 0)
            <div class="cp-media-grid">
                @foreach($images as $img)
                    <div class="cp-media-card">
                        <div class="cp-media-thumb">
                            <img src="{{ asset($img->image_path) }}" alt="">
                        </div>
                        <div class="cp-media-body">
                            <form action="{{ route('commission-images.delete', [$img->id]) }}" method="POST" onsubmit="return confirm('Delete this image?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="cp-small-link cp-small-danger"><i class="fa fa-trash"></i> Delete Image</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted">No images uploaded yet.</p>
        @endif
    @endcomponent

    {{-- VIDEOS --}}
    @component('components.widget', ['class' => 'box-primary', 'title' => 'Product Videos'])
        <form action="{{ action([\App\Http\Controllers\CommissionProductController::class, 'storeVideo'], [$cp->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group"><label>Upload Video</label><input type="file" name="video_file" class="form-control" accept="video/*"></div>
                </div>
                <div class="col-md-5">
                    <div class="form-group"><label>OR Video URL</label><input type="url" name="video_url" class="form-control"></div>
                </div>
                <div class="col-md-2" style="padding-top:24px;">
                    <button type="submit" class="cp-btn cp-btn-blue"><i class="fa fa-plus"></i> Add</button>
                </div>
                <div class="col-md-12">
                    <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control"></div>
                </div>
            </div>
        </form>

        @if($videos->count() > 0)
            <div class="cp-media-grid" style="margin-top:14px;">
                @foreach($videos as $v)
                    <div class="cp-media-card">
                        <div class="cp-media-thumb">
                            @if($v->video_file)
                                <video controls preload="metadata"><source src="{{ asset($v->video_file) }}" type="video/mp4"></video>
                            @elseif($v->video_url)
                                <a href="{{ $v->video_url }}" target="_blank" class="cp-small-link"><i class="fa fa-external-link-alt"></i> Open</a>
                            @endif
                        </div>
                        <div class="cp-media-body">
                            <div style="font-size:13px;font-weight:600;color:#0f2a4d;">{{ $v->title ?? 'Product Video' }}</div>
                            <form action="{{ route('commission-videos.delete', [$v->id]) }}" method="POST" onsubmit="return confirm('Delete this video?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="cp-small-link cp-small-danger"><i class="fa fa-trash"></i> Delete Video</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted" style="margin-top:14px;">No videos added yet.</p>
        @endif
    @endcomponent
</section>
@endsection