@extends('dashboard.master.app')

@section('title', __('Site Settings'))

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-custom">
            <div class="card-header">
                <h3 class="card-title">{{ __('Global Site Settings') }}</h3>
            </div>
            
            <form action="{{ route('dashboard.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label text-right">{{ __('Site Name') }}:</label>
                        <div class="col-lg-6">
                            <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? '' }}" placeholder="TicketGoo">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label text-right">{{ __('Primary Accent Color') }}:</label>
                        <div class="col-lg-6">
                            <input type="color" name="primary_color" class="form-control" value="{{ $settings['primary_color'] ?? '#1D4ED8' }}" style="height: 40px; padding: 0.2rem;">
                            <small class="form-text text-muted">{{ __('Default is Royal Blue (#1D4ED8).') }}</small>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label text-right">{{ __('Primary Background Color') }}:</label>
                        <div class="col-lg-6">
                            <input type="color" name="bg_color" class="form-control" value="{{ $settings['bg_color'] ?? '#FFFFFF' }}" style="height: 40px; padding: 0.2rem;">
                            <small class="form-text text-muted">{{ __('Default is White (#FFFFFF).') }}</small>
                        </div>
                    </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label text-right">{{ __('Support Phone') }}:</label>
                        <div class="col-lg-6">
                            <input type="text" name="support_phone" class="form-control" value="{{ $settings['support_phone'] ?? '' }}" placeholder="+201000000000">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label text-right">{{ __('Facebook URL') }}:</label>
                        <div class="col-lg-6">
                            <input type="url" name="facebook_url" class="form-control" value="{{ $settings['facebook_url'] ?? '' }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label text-right">{{ __('Twitter URL') }}:</label>
                        <div class="col-lg-6">
                            <input type="url" name="twitter_url" class="form-control" value="{{ $settings['twitter_url'] ?? '' }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label text-right">{{ __('Instagram URL') }}:</label>
                        <div class="col-lg-6">
                            <input type="url" name="instagram_url" class="form-control" value="{{ $settings['instagram_url'] ?? '' }}">
                        </div>
                    </div>
                </div>
                
                <div class="card-footer">
                    <div class="row">
                        <div class="col-lg-3"></div>
                        <div class="col-lg-6">
                            <button type="submit" class="btn btn-success mr-2">{{ __('Save Changes') }}</button>
                            <button type="reset" class="btn btn-secondary">{{ __('Cancel') }}</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
