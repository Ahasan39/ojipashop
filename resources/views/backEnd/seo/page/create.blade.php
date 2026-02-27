@extends('backEnd.layouts.master')
@section('title', 'General Setting Create')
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
                    <h4 class="page-title">SEO Create</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">

                        <form action="{{ route('seo.page.store') }}" method="POST" class="row" data-parsley-validate
                            enctype="multipart/form-data">
                            @csrf

                            {{-- Website Name --}}
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Website Name *</label>
                                    <input type="text" class="form-control @error('website_name') is-invalid @enderror"
                                        name="website_name" value="{{ old('website_name') }}" required>
                                    @error('website_name')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Website Domain --}}
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Website Domain *</label>
                                    <input type="text" class="form-control @error('website_domain') is-invalid @enderror"
                                        name="website_domain" value="{{ old('website_domain') }}" required>
                                    @error('website_domain')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Page URL --}}
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Page URL *</label>
                                    <input type="text" class="form-control @error('url') is-invalid @enderror"
                                        name="url" placeholder="about" value="{{ old('url') }}" required>
                                    @error('url')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Meta Title --}}
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Meta Title</label>
                                    <input type="text" class="form-control @error('meta_title') is-invalid @enderror"
                                        name="meta_title" value="{{ old('meta_title') }}">
                                    @error('meta_title')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Meta Description --}}
                            <div class="col-sm-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Meta Description</label>
                                    <textarea name="meta_description" rows="5" class="form-control @error('meta_description') is-invalid @enderror">{{ old('meta_description') }}</textarea>
                                    @error('meta_description')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Meta Keywords --}}
                            <div class="col-sm-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Meta Keywords</label>
                                    <textarea name="meta_keywords" rows="3" class="form-control @error('meta_keywords') is-invalid @enderror">{{ old('meta_keywords') }}</textarea>
                                    @error('meta_keywords')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Meta Robots --}}
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Meta Robots</label>
                                    <input type="text" class="form-control @error('meta_robots') is-invalid @enderror"
                                        name="meta_robots" placeholder="index, follow"
                                        value="{{ old('meta_robots', 'index, follow') }}">
                                    @error('meta_robots')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Meta Author --}}
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Meta Author</label>
                                    <input type="text" class="form-control @error('meta_author') is-invalid @enderror"
                                        name="meta_author" placeholder="Company / Author Name"
                                        value="{{ old('meta_author') }}">
                                    @error('meta_author')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Google Site Verification --}}
                            <div class="col-sm-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Google Site Verification</label>
                                    <input type="text"
                                        class="form-control @error('google_site_verification') is-invalid @enderror"
                                        name="google_site_verification" placeholder="Google verification code"
                                        value="{{ old('google_site_verification') }}">
                                    @error('google_site_verification')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Social Title --}}
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Social Title</label>
                                    <input type="text" class="form-control" name="social_title"
                                        value="{{ old('social_title') }}">
                                </div>
                            </div>

                            {{-- Social Image --}}
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Social Image</label>
                                    <input type="file" class="form-control" name="social_image">
                                </div>
                            </div>

                            {{-- Social Description --}}
                            <div class="col-sm-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Social Description</label>
                                    <textarea name="social_description" rows="4" class="form-control">{{ old('social_description') }}</textarea>
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="d-block">Status</label>
                                    <label class="switch">
                                        <input type="checkbox" value="1" name="status" checked>
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>

                            {{-- Submit --}}
                            <div class="col-12">
                                <input type="submit" class="btn btn-success" value="Submit">
                            </div>

                        </form>


                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection


@section('script')
    <script src="{{ asset('public/backEnd/') }}/assets/libs/parsleyjs/parsley.min.js"></script>
    <script src="{{ asset('public/backEnd/') }}/assets/js/pages/form-validation.init.js"></script>
    <script src="{{ asset('public/backEnd/') }}/assets/libs/select2/js/select2.min.js"></script>
    <script src="{{ asset('public/backEnd/') }}/assets/js/pages/form-advanced.init.js"></script>


@endsection
