@extends('superadmin.layouts.app')

@section('content')
 @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{--  VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="nk-block nk-block-lg">
        <div class="nk-block-head">
            <div class="nk-block-head-content">
                <h4 class="nk-block-title">Edit SEO for {{ $tenant->name }}</h4>
                <div class="nk-block-des">
                    <p>Update SEO meta details for this tenant.</p>
                </div>
            </div>
        </div>
        <div class="card card-bordered">
            <div class="card-inner">
                <form method="POST" action="{{ route('superadmin.users.seo.update', $tenant->id) }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="seo_title">SEO Title</label>
                        <input type="text" name="seo_title" class="form-control"
                            value="{{ old('seo_title', $tenant->seo_title) }}">
                        @error('seo_title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="seo_description">SEO Description</label>
                        <textarea name="seo_description" class="form-control" rows="3">{{ old('seo_description', $tenant->seo_description) }}</textarea>
                        @error('seo_description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="seo_keywords">SEO Keywords (like : keyword1, keyword2,
                            keyword3)</label>
                        <textarea name="seo_keywords" class="form-control" rows="2">{{ old('seo_keywords', $tenant->seo_keywords) }}</textarea>
                        @error('seo_keywords')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Update SEO</button>
                        <a href="{{ route('superadmin.users.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ================= SEO SCRIPTS ================= --}}
    <div class="nk-block nk-block-lg mt-4">
        <div class="nk-block-head">
            <div class="nk-block-head-content">
                <h4 class="nk-block-title">SEO Setup (Scripts & Files)</h4>
                <div class="nk-block-des">
                    <p>Add verification & tracking scripts for this tenant.</p>
                </div>
            </div>
        </div>

        <div class="card card-bordered">
            <div class="card-inner">
                <form method="POST" action="{{ route('superadmin.users.seo.setup.update', $tenant->id) }}"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">Google Analytics 4 (Script)</label>
                        <textarea name="google_analytics_ga4" class="form-control" rows="4">
{{ old('google_analytics_ga4', $seoSetup->google_analytics_ga4 ?? '') }}
</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Google Tag Manager (Script)</label>
                        <textarea name="google_tag_manager" class="form-control" rows="4">
{{ old('google_tag_manager', $seoSetup->google_tag_manager ?? '') }}
</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Google Search Console (Script)</label>
                        <textarea name="google_search_console" class="form-control" rows="3">
{{ old('google_search_console', $seoSetup->google_search_console ?? '') }}
</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Bing Webmaster Tools (Script)</label>
                        <textarea name="bing_webmaster_tools" class="form-control" rows="3">
{{ old('bing_webmaster_tools', $seoSetup->bing_webmaster_tools ?? '') }}
</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Google Merchant Center (Script)</label>
                        <textarea name="google_merchant_center" class="form-control" rows="3">
{{ old('google_merchant_center', $seoSetup->google_merchant_center ?? '') }}
</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">PageSpeed Insights API Script</label>
                        <textarea name="pagespeed_insights_api" class="form-control" rows="3">
{{ old('pagespeed_insights_api', $seoSetup->pagespeed_insights_api ?? '') }}
</textarea>
                    </div>

                    <hr>

              
                    <div class="form-group">
                        <label class="form-label">Sitemap.xml</label>
                        <textarea name="sitemap" class="form-control" rows="3">
{{ old('sitemap', $seoSetup->sitemap ?? '') }}
</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Robots.txt</label>
                        <textarea name="robots" class="form-control" rows="3">
{{ old('robots', $seoSetup->robots ?? '') }}
</textarea>
                    </div>

                    

                    <div class="form-group mt-3">
                     <button type="submit" class="btn btn-primary">Update SEO Setup</button>
                    <a href="{{ route('superadmin.users.index') }}" class="btn btn-light">Cancel</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
