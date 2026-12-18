@extends('layouts.app')
@section('title', 'Product Videos')

@section('content')
<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">
        Product Videos
        <small class="tw-text-sm md:tw-text-base tw-text-gray-700 tw-font-semibold">
            {{ $cp->product->name ?? '' }}
        </small>
    </h1>
</section>

<section class="content no-print">
    @component('components.widget', ['class' => 'box-primary', 'title' => 'Add New Video'])
        <form action="{{ action([\App\Http\Controllers\CommissionProductController::class, 'storeVideo'], [$cp->id]) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Upload Video from Laptop</label>
                        <input type="file" name="video_file" class="form-control" accept="video/*">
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
                        <label>Title</label>
                        <input type="text" name="title" class="form-control">
                    </div>
                </div>
            </div>
            <button type="submit" class="tw-dw-btn tw-dw-btn-primary tw-dw-btn-sm">Add Video</button>
            <a href="{{ action([\App\Http\Controllers\CommissionProductController::class, 'index']) }}"
               class="tw-dw-btn tw-dw-btn-outline tw-dw-btn-sm">Back</a>
        </form>
    @endcomponent

    @component('components.widget', ['class' => 'box-primary', 'title' => 'Existing Videos'])
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Preview</th>
                        <th>Source</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($videos as $v)
                        <tr>
                            <td>{{ $v->title }}</td>
                            <td>
                                @if($v->video_file)
                                    <video width="240" controls>
                                        <source src="{{ asset($v->video_file) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                @elseif($v->video_url)
                                    <a href="{{ $v->video_url }}" target="_blank">Watch Online</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($v->video_file) Uploaded File
                                @elseif($v->video_url) URL
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('commission-videos.delete', [$v->id]) }}" method="POST" onsubmit="return confirm('Delete this video?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-error"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">No videos yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endcomponent
</section>
@endsection