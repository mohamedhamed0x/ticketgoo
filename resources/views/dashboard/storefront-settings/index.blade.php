@extends('dashboard.master.app')
@section('title')
    {{ __('Storefront Settings') }}
@endsection

@section('content')
    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('Brand & Colors') }}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <form action="{{ route('dashboard.storefront-settings.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label for="primary_color">{{ __('Primary Color') }}</label>
                                        <input type="color" id="primary_color" name="settings[primary_color]" class="form-control" value="{{ tenant_setting('primary_color', '#0B225A') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="secondary_color">{{ __('Secondary Color') }}</label>
                                        <input type="color" id="secondary_color" name="settings[secondary_color]" class="form-control" value="{{ tenant_setting('secondary_color', '#E50914') }}">
                                    </div>
                                </div>
                                
                                <div class="form-group row mt-3">
                                    <div class="col-md-6">
                                        <label for="logo">{{ __('Store Logo') }}</label>
                                        <input type="file" id="logo" name="settings_files[logo]" class="form-control">
                                        @if(tenant_setting('logo'))
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/' . tenant_setting('logo')) }}" alt="Logo" width="150">
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <label for="favicon">{{ __('Favicon') }}</label>
                                        <input type="file" id="favicon" name="settings_files[favicon]" class="form-control">
                                        @if(tenant_setting('favicon'))
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/' . tenant_setting('favicon')) }}" alt="Favicon" width="64">
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <hr>

                                <h4 class="card-title mt-4">{{ __('Social Links') }}</h4>
                                
                                <div class="form-group row mt-3">
                                    <div class="col-md-6">
                                        <label for="facebook">{{ __('Facebook URL') }}</label>
                                        <input type="url" id="facebook" name="settings[social_facebook]" class="form-control" value="{{ tenant_setting('social_facebook') }}" placeholder="https://facebook.com/...">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="twitter">{{ __('Twitter / X URL') }}</label>
                                        <input type="url" id="twitter" name="settings[social_twitter]" class="form-control" value="{{ tenant_setting('social_twitter') }}" placeholder="https://twitter.com/...">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label for="instagram">{{ __('Instagram URL') }}</label>
                                        <input type="url" id="instagram" name="settings[social_instagram]" class="form-control" value="{{ tenant_setting('social_instagram') }}" placeholder="https://instagram.com/...">
                                    </div>
                                </div>

                                <div class="form-group text-right mt-4">
                                    <button type="submit" class="btn btn-primary">{{ __('Save Settings') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
