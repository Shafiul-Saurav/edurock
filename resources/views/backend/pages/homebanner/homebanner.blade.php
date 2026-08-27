@extends('backend.layouts.master')

@section('title', 'Home Banner')

@push('backend_style')
@include('backend.pages.common.style')
@endpush

@section('backend_content')
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div>
                    <h1 class="page-title">Home Banner</h1>
                </div>
                <div class="ms-auto pageheader-btn">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Home Banner</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-header border-bottom d-flex justify-content-between">
                    <h3 class="card-title">Home Banner Setting</h3>
                </div>
                <div class="card-body">
                    @if(session('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('homebanner.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-row">
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <label for="small_title">Small Title <span class="text-muted">(e.g. Education Solution)</span></label>
                                    <input type="text" name="small_title" class="form-control @error('small_title') is-invalid @enderror" id="small_title" value="{{ old('small_title', $homebanner->small_title ?? '') }}">
                                    @error('small_title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <label for="title">Banner Title</label>
                                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" id="title" value="{{ old('title', $homebanner->title ?? '') }}">
                                    @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <label for="sub_title">Sub-title</label>
                                    <input type="text" name="sub_title" class="form-control @error('sub_title') is-invalid @enderror" id="sub_title" value="{{ old('sub_title', $homebanner->sub_title ?? '') }}">
                                    @error('sub_title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="summernote"
                                        class="form-control @error('description') is-invalid @enderror"
                                        cols="30" rows="4">{{ old('description', $homebanner->description ?? '') }}</textarea>
                                    @error('description')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Button One --}}
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="button_one_text">Button One Text</label>
                                    <input type="text" name="button_one_text" class="form-control" id="button_one_text" value="{{ old('button_one_text', $homebanner->button_one_text ?? '') }}" placeholder="e.g. View Courses">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="button_one_url">Button One URL</label>
                                    <input type="text" name="button_one_url" class="form-control" id="button_one_url" value="{{ old('button_one_url', $homebanner->button_one_url ?? '') }}" placeholder="e.g. /courses">
                                </div>
                            </div>

                            {{-- Button Two --}}
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="button_two_text">Button Two Text</label>
                                    <input type="text" name="button_two_text" class="form-control" id="button_two_text" value="{{ old('button_two_text', $homebanner->button_two_text ?? '') }}" placeholder="e.g. Find out more">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="button_two_url">Button Two URL</label>
                                    <input type="text" name="button_two_url" class="form-control" id="button_two_url" value="{{ old('button_two_url', $homebanner->button_two_url ?? '') }}" placeholder="e.g. /about">
                                </div>
                            </div>

                            {{-- Images --}}
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <label for="banner_image">Banner Image One <span class="text-danger">*</span></label>
                                    <input type="file" name="banner_image" class="dropify" data-default-file="{{ asset($homebanner->banner_image ?? null) }}" data-height="200" data-max-width="650" data-max-height="810" data-allowed-file-extensions="png jpg webp"/>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <label for="banner_image_2nd">Banner Image Two <span class="text-danger">*</span></label>
                                    <input type="file" name="banner_image_2nd" class="dropify" data-default-file="{{ asset($homebanner->banner_image_2nd ?? null) }}" data-height="200" data-max-width="650" data-max-height="810" data-allowed-file-extensions="png jpg webp"/>
                                </div>
                            </div>

                            @if(isset($homebanner))
                                <div class="col-12 mb-3">
                                    @if($homebanner->banner_image)
                                        <img src="{{ asset($homebanner->banner_image) }}" class="img-fluid me-2" alt="Banner Image 1" style="width: 200px;">
                                    @endif
                                    @if($homebanner->banner_image_2nd)
                                        <img src="{{ asset($homebanner->banner_image_2nd) }}" class="img-fluid" alt="Banner Image 2" style="width: 200px;">
                                    @endif
                                </div>
                            @endif
                        </div>
                        <button class="btn btn-secondary" type="submit">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->
@endsection

@push('backend_script')
@include('backend.pages.common.script')
<script>
    $(document).ready(function() {
        $('.dropify').dropify({
            messages: {
                'default': 'Drag and drop a file here or click',
                'replace': 'Drag and drop or click to replace',
                'remove':  'Remove',
                'error':   'Ooops, something wrong happened.'
            },
            error: {
                'fileSize': 'The file size is too big (256K max).',
                'minWidth': 'The image width is too small (100px min).',
                'maxWidth': 'The image width is too big (600px max).',
                'minHeight': 'The image height is too small (100px min).',
                'maxHeight': 'The image height is too big (600px max).',
                'imageFormat': 'The image format is not allowed (jpg, png only).'
            }
        });
    });
</script>
@endpush
