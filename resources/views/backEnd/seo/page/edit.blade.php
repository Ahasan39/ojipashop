@extends('backEnd.layouts.master')
@section('title', 'General Setting Update')
@section('css')
    <link href="{{ asset('public/backEnd') }}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />

@endsection
@section('content')
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <a href="{{ route('seo.page.index') }}" class="btn btn-primary rounded-pill">Manage</a>
                    </div>
                    <h4 class="page-title">SEO Update</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->
      <div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <form action="{{ route('seo.page.update') }}" method="POST" class="row" data-parsley-validate=""
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $edit_data->id }}">

                    {{-- Website Name --}}
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="website_name" class="form-label">Website Name *</label>
                            <input type="text" class="form-control @error('website_name') is-invalid @enderror"
                                name="website_name" value="{{ $edit_data->website_name }}" id="website_name" required>
                            @error('website_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    {{-- Website Domain --}}
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="website_domain" class="form-label">Website Domain *</label>
                            <input type="text" class="form-control @error('website_domain') is-invalid @enderror"
                                name="website_domain" value="{{ $edit_data->website_domain }}" id="website_domain" required>
                            @error('website_domain')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    {{-- Page URL --}}
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="url" class="form-label">Page URL *</label>
                            <input type="text" class="form-control @error('url') is-invalid @enderror"
                                name="url" value="{{ $edit_data->url }}" id="url" placeholder="/about" required>
                            @error('url')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    {{-- Meta Title --}}
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="meta_title" class="form-label">Meta Title (SEO)</label>
                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror"
                                name="meta_title" value="{{ $edit_data->meta_title }}" id="meta_title">
                            @error('meta_title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    {{-- Meta Description --}}
                    <div class="col-sm-12 mb-3">
                        <div class="form-group">
                            <label for="meta_description" class="form-label">Meta Description (SEO)</label>
                            <textarea name="meta_description" rows="6"
                                class=" form-control @error('meta_description') is-invalid @enderror">{{ $edit_data->meta_description }}</textarea>
                            @error('meta_description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    {{-- Meta Keywords --}}
                    <div class="col-sm-12 mb-3">
                        <div class="form-group">
                            <label for="meta_keywords" class="form-label">Meta Keywords (SEO)</label>
                            <textarea name="meta_keywords" rows="6"
                                class=" form-control @error('meta_keywords') is-invalid @enderror">{{ $edit_data->meta_keywords }}</textarea>
                            @error('meta_keywords')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    {{-- Meta Robots --}}
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="meta_robots" class="form-label">Meta Robots</label>
                            <input type="text" class="form-control @error('meta_robots') is-invalid @enderror"
                                name="meta_robots" value="{{ $edit_data->meta_robots ?? 'index, follow' }}"
                                placeholder="index, follow">
                            @error('meta_robots')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    {{-- Meta Author --}}
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="meta_author" class="form-label">Meta Author</label>
                            <input type="text" class="form-control @error('meta_author') is-invalid @enderror"
                                name="meta_author" value="{{ $edit_data->meta_author }}" placeholder="Author / Company Name">
                            @error('meta_author')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    {{-- Google Site Verification --}}
                    <div class="col-sm-12 mb-3">
                        <div class="form-group">
                            <label for="google_site_verification" class="form-label">Google Site Verification</label>
                            <input type="text" class="form-control @error('google_site_verification') is-invalid @enderror"
                                name="google_site_verification" value="{{ $edit_data->google_site_verification }}" placeholder="Google verification code">
                            @error('google_site_verification')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    {{-- Social Title --}}
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="social_title" class="form-label">Social Title</label>
                            <input type="text" class="form-control" name="social_title" value="{{ $edit_data->social_title }}">
                        </div>
                    </div>
                     {{-- Social Image --}}
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="social_image" class="form-label">Social Image</label>
                            <input type="file" class="form-control" name="social_image">
                            @if($edit_data->social_image)
                                <img src="{{ asset($edit_data->social_image) }}" class="edit-image mt-2" style="height:50px;" alt="">
                            @endif
                        </div>
                    </div>

                    {{-- Social Description --}}
                    <div class="col-sm-12 mb-3">
                        <div class="form-group">
                            <label for="social_description" class="form-label">Social Description</label>
                            <textarea name="social_description" rows="4" class="form-control">{{ $edit_data->social_description }}</textarea>
                        </div>
                    </div>

                   

                    {{-- Status --}}
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="status" class="d-block">Status</label>
                            <label class="switch">
                                <input type="checkbox" value="1" name="status" @if($edit_data->status == 1) checked @endif>
                                <span class="slider round"></span>
                            </label>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="col-12">
                        <input type="submit" class="btn btn-success" value="Update">
                    </div>

                </form>

            </div> <!-- end card-body -->
        </div> <!-- end card -->
    </div> <!-- end col -->
</div>

    </div>
@endsection


@section('script')
    <script src="{{ asset('public/backEnd/') }}/assets/libs/parsleyjs/parsley.min.js"></script>
    <script src="{{ asset('public/backEnd/') }}/assets/js/pages/form-validation.init.js"></script>
    <script src="{{ asset('public/backEnd/') }}/assets/libs/select2/js/select2.min.js"></script>
    <script src="{{ asset('public/backEnd/') }}/assets/js/pages/form-advanced.init.js"></script>
    <!-- Plugins js -->
 
@endsection
