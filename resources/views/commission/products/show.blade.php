@extends('layouts.app')
@section('title', 'View Commission Product')

@section('content')

{{-- Inline styles (no dependency on @yield('css')) --}}
<style>
    .cp-view-toolbar {
        display: flex; flex-wrap: wrap; gap: 10px;
        background: #ffffff; border: 1px solid #c7d9f0;
        border-radius: 12px; padding: 12px 16px;
        box-shadow: 0 2px 6px rgba(15,45,95,.05);
        margin-bottom: 16px;
    }
    .cp-btn {
        display: inline-flex; align-items: center; gap: 6px;
        border: none; border-radius: 10px; height: 40px;
        padding: 0 18px; font-weight: 600; font-size: 13px;
        cursor: pointer; text-decoration: none; transition: all .15s;
    }
    .cp-btn-sm { height: 34px; padding: 0 14px; font-size: 12.5px; }
    .cp-btn-blue { background: #1e3a6e; color: #ffffff !important; }
    .cp-btn-blue:hover { background: #142a52; }
    .cp-btn-outline { background: #ffffff; color: #1e3a6e; border: 1px solid #c7d9f0; }
    .cp-btn-outline:hover { background: #eef4fb; }

    .cp-view-card {
        background: #ffffff; border: 1px solid #c7d9f0;
        border-radius: 14px; padding: 18px;
        box-shadow: 0 4px 12px rgba(15,45,95,.06);
    }
    .cp-view-image {
        width: 100%; height: 340px;
        background: linear-gradient(135deg, #eef4fb 0%, #dce8f7 100%);
        border-radius: 12px; display: flex; align-items: center; justify-content: center;
        overflow: hidden;
    }
    .cp-view-image img { width: 100%; height: 100%; object-fit: contain; }
    .cp-no-image { text-align: center; color: #94b4dc; font-size: 15px; }
    .cp-no-image i { display: block; font-size: 48px; margin-bottom: 8px; }

    .cp-view-title {
        font-size: 22px; font-weight: 700; color: #0f2a4d;
        margin: 0 0 14px 0;
    }
    .cp-info-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 9px 0; border-bottom: 1px dashed #dce8f7;
        font-size: 14px;
    }
    .cp-info-label { color: #3d5c82; font-weight: 600; }
    .cp-info-value { color: #0f2a4d; font-weight: 700; }
    .cp-info-blue { color: #1d4ed8; }
    .cp-badge { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 600; }
    .cp-badge-active { background: #dbeafe; color: #1e3a6e; }
    .cp-badge-inactive { background: #fee2e2; color: #991b1b; }

    .cp-view-desc {
        margin-top: 14px; padding-top: 12px;
        border-top: 1px solid #edf3fb;
    }
    .cp-desc-text { font-size: 13.5px; color: #334155; line-height: 1.6; }

    .cp-video-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 14px;
    }
    .cp-video-header h4 { color: #0f2a4d; font-weight: 700; font-size: 16px; margin: 0; }

    /* Daraz-style carousel */
    .cp-carousel-wrapper {
        position: relative;
        padding: 0 36px;
    }
    .cp-carousel-track {
        display: flex !important;
        flex-direction: row !important;
        gap: 16px;
        overflow-x: auto;
        scroll-behavior: smooth;
        scroll-snap-type: x mandatory;
        padding-bottom: 8px;
        scrollbar-width: thin;
    }
    .cp-carousel-track::-webkit-scrollbar { height: 8px; }
    .cp-carousel-track::-webkit-scrollbar-thumb {
        background: #c7d9f0; border-radius: 10px;
    }

    .cp-video-card {
        flex: 0 0 260px !important;
        scroll-snap-align: start;
        border: 1px solid #dce8f7;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 2px 6px rgba(15,45,95,.05);
        display: flex; flex-direction: column;
        transition: transform .15s, box-shadow .15s;
    }
    .cp-video-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(15,45,95,.10);
    }

    .cp-video-frame {
        width: 100%;
        aspect-ratio: 16 / 9;
        background: #0f172a;
        display: flex; align-items: center; justify-content: center;
        overflow: hidden;
    }
    .cp-video-frame video,
    .cp-video-frame iframe {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover;
        border: none;
        display: block;
    }

    .cp-video-body { padding: 10px 12px; }
    .cp-video-title {
        font-size: 13.5px; font-weight: 600; color: #0f2a4d;
        margin-bottom: 6px; white-space: nowrap;
        overflow: hidden; text-overflow: ellipsis;
    }
    .cp-video-actions { display: flex; gap: 12px; align-items: center; }
    .cp-small-link {
        font-size: 12px; color: #1e3a6e; text-decoration: none;
        background: none; border: none; cursor: pointer; padding: 0;
    }
    .cp-small-link:hover { text-decoration: underline; }
    .cp-small-danger { color: #b91c1c; }
    .cp-video-link { color: #ffffff; font-size: 13.5px; text-decoration: none; }
    .cp-video-empty { color: #94b4dc; font-size: 13px; }

    .cp-carousel-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 32px; height: 32px;
        border-radius: 50%;
        border: 1px solid #c7d9f0;
        background: #ffffff;
        color: #1e3a6e;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        z-index: 5;
        box-shadow: 0 2px 6px rgba(15,45,95,.12);
        transition: all .15s;
    }
    .cp-carousel-arrow:hover {
        background: #1e3a6e; color: #ffffff; border-color: #1e3a6e;
    }
    .cp-arrow-left  { left: 0; }
    .cp-arrow-right { right: 0; }

    .cp-empty { text-align: center; color: #94b4dc; }

    @media (max-width: 768px) {
        .cp-view-image { height: 240px; }
        .cp-carousel-wrapper { padding: 0 28px; }
        .cp-video-card { flex: 0 0 200px !important; }
    }
</style>

<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">
        Product Details
        <small class="tw-text-sm md:tw-text-base tw-text-gray-700 tw-font-semibold">
            Image, videos, commission & description
        </small>
    </h1>
</section>

<section class="content no-print">
    <div class="row">
        <div class="col-md-12">

            {{-- TOOLBAR --}}
            <div class="cp-view-toolbar">
                <a href="{{ action([\App\Http\Controllers\CommissionProductController::class, 'index']) }}"
                   class="cp-btn cp-btn-outline">
                    <i class="fa fa-arrow-left"></i> Back to List
                </a>
                <a href="{{ action([\App\Http\Controllers\CommissionProductController::class, 'edit'], [$cp->id]) }}"
                   class="cp-btn cp-btn-blue">
                    <i class="fa fa-edit"></i> Edit Product
                </a>
                <a href="{{ action([\App\Http\Controllers\CommissionProductController::class, 'videos'], [$cp->id]) }}"
                   class="cp-btn cp-btn-outline">
                    <i class="fa fa-video"></i> Manage Videos
                </a>
            </div>

            {{-- TOP: Image + Info --}}
            <div class="row">
                <div class="col-md-5">
                    <div class="cp-view-card">
                        <div class="cp-view-image">
                            @if($productImage)
                                <img src="{{ $productImage }}" alt="{{ $product->name ?? '' }}">
                            @else
                                <div class="cp-no-image">
                                    <i class="fa fa-image"></i>
                                    <span>No image</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="cp-view-card">
                        <h2 class="cp-view-title">{{ $product->name ?? '—' }}</h2>

                        <div class="cp-info-row">
                            <span class="cp-info-label">Price</span>
                            <span class="cp-info-value">{{ $cp->price ? number_format($cp->price, 2) : '—' }}</span>
                        </div>

                        <div class="cp-info-row">
                            <span class="cp-info-label">Commission %</span>
                            <span class="cp-info-value cp-info-blue">{{ number_format($cp->commission_percent, 2) }} %</span>
                        </div>

                        <div class="cp-info-row">
                            <span class="cp-info-label">Status</span>
                            <span class="cp-info-value">
                                @if($cp->is_active)
                                    <span class="cp-badge cp-badge-active">Active</span>
                                @else
                                    <span class="cp-badge cp-badge-inactive">Inactive</span>
                                @endif
                            </span>
                        </div>

                        <div class="cp-info-row" style="border-bottom: none;">
                            <span class="cp-info-label">Videos</span>
                            <span class="cp-info-value">{{ $videos->count() }}</span>
                        </div>

                        @if($cp->description)
                            <div class="cp-view-desc">
                                <div class="cp-info-label" style="margin-bottom: 6px;">Description</div>
                                <div class="cp-desc-text">{{ $cp->description }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- DARAZ-STYLE VIDEO CAROUSEL --}}
            <div style="margin-top: 20px;">
                <div class="cp-view-card">
                    <div class="cp-video-header">
                        <h4><i class="fa fa-video"></i> Product Videos</h4>
                        <a href="{{ action([\App\Http\Controllers\CommissionProductController::class, 'videos'], [$cp->id]) }}"
                           class="cp-btn cp-btn-blue cp-btn-sm">
                            <i class="fa fa-plus"></i> Manage Videos
                        </a>
                    </div>

                    @if($videos->count() > 0)
                        <div class="cp-carousel-wrapper">
                            <button type="button" class="cp-carousel-arrow cp-arrow-left" id="cp_scroll_left" title="Scroll Left">
                                <i class="fa fa-chevron-left"></i>
                            </button>

                            <div class="cp-carousel-track" id="cp_video_track">
                                @foreach($videos as $v)
                                    <div class="cp-video-card">
                                        <div class="cp-video-frame">
                                            @if($v->video_file)
                                                <video controls preload="metadata" playsinline>
                                                    <source src="{{ asset($v->video_file) }}" type="video/mp4">
                                                </video>
                                            @elseif($v->video_url)
                                                @php
                                                    $url = $v->video_url;
                                                    $embed = null;
                                                    if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]+)/', $url, $m)) {
                                                        $embed = 'https://www.youtube.com/embed/' . $m[1];
                                                    } elseif (preg_match('/vimeo\.com\/(\d+)/', $url, $m)) {
                                                        $embed = 'https://player.vimeo.com/video/' . $m[1];
                                                    }
                                                @endphp
                                                @if($embed)
                                                    <iframe src="{{ $embed }}" frameborder="0"
                                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                            allowfullscreen></iframe>
                                                @else
                                                    <a href="{{ $url }}" target="_blank" class="cp-video-link">
                                                        <i class="fa fa-external-link-alt"></i> Open Video
                                                    </a>
                                                @endif
                                            @else
                                                <div class="cp-video-empty">No preview</div>
                                            @endif
                                        </div>
                                        <div class="cp-video-body">
                                            <div class="cp-video-title">{{ $v->title ?? 'Product Video' }}</div>
                                            <div class="cp-video-actions">
                                                @if($v->video_file)
                                                    <a href="{{ asset($v->video_file) }}" target="_blank" class="cp-small-link"><i class="fa fa-download"></i> Open</a>
                                                @elseif($v->video_url)
                                                    <a href="{{ $v->video_url }}" target="_blank" class="cp-small-link"><i class="fa fa-external-link-alt"></i> Open</a>
                                                @endif
                                                <form action="{{ route('commission-videos.delete', [$v->id]) }}" method="POST"
                                                      onsubmit="return confirm('Delete this video?');" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="cp-small-link cp-small-danger">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" class="cp-carousel-arrow cp-arrow-right" id="cp_scroll_right" title="Scroll Right">
                                <i class="fa fa-chevron-right"></i>
                            </button>
                        </div>
                    @else
                        <div class="cp-empty" style="padding: 30px 0;">
                            <i class="fa fa-video-slash" style="font-size:28px;color:#c3d4ea;"></i>
                            <p>No videos added yet.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var track = document.getElementById('cp_video_track');
        if (!track) return;

        var scrollAmount = 276; // 260px card + 16px gap
        var leftBtn  = document.getElementById('cp_scroll_left');
        var rightBtn = document.getElementById('cp_scroll_right');

        leftBtn.addEventListener('click', function () {
            track.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        });

        rightBtn.addEventListener('click', function () {
            track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        });

        function updateArrows() {
            var maxScroll = track.scrollWidth - track.clientWidth;
            leftBtn.style.opacity  = track.scrollLeft <= 4 ? '0.35' : '1';
            rightBtn.style.opacity = track.scrollLeft >= maxScroll - 4 ? '0.35' : '1';
        }
        track.addEventListener('scroll', updateArrows);
        updateArrows();
    });
</script>

@endsection