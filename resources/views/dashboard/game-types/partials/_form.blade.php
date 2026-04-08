@if($errors->any())
    {!! implode('', $errors->all('<div>:message</div>')) !!}
@endif

@push('header')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.snow.css" integrity="sha512-ggYQiYwuFFyThzEv6Eo6g/uPLis4oUynsE88ovEde5b2swycOh9SlAI8FL/cL2AkGGNnWADPXcX2UnPIJS2ozw==" crossorigin="anonymous" referrerpolicy="no-referrer" />    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.core.css" integrity="sha512-a7lWBqHHHcLWWynFie8nxZ2haAUHs34w7XiVra9AjlL+/XpDK1GOAGfzcAoLW978tD8/fym7JYxDxg8uPszyfw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

@if(isset($gameType->thumbnail))
    <div class="col-md-12">
        <img id="thumbnail" src="{{ url($gameType->thumbnail) }}" style="width: 100px; margin: 20px;" alt="{{ $gameType->name }}" >
    </div>
@else
    <div class="col-md-12">
        <img id="thumbnail" src="{{url('favicon.ico')}}" style="width: 100px; margin: 20px;" alt="{{ $gameType->name }}">
    </div>
@endif
<div class="py-1 col-md-12">
    <label class="form-label {{ hidden_on_show()}}" > {{ __('Thumbnail') }}</label>
    <br>
    {!! html()->file('thumbnail')
        ->class('form-control col '. hidden_on_show())
        ->attribute('placeholder', __('Thumbnail'))
        ->attribute('onchange', 'loadThumbnail(event)') !!}    {{ input_error($errors, 'thumbnail') }}
</div>

@if(isset($gameType->image))
    <div class="col-md-12">
        <img id="image" src="{{ url($gameType->image) }}" style="width: 100px; margin: 20px;" alt="{{ $gameType->name }}" >
    </div>
@else
    <div class="col-md-12">
        <img id="image" src="{{url('favicon.ico')}}" style="width: 100px; margin: 20px;" alt="{{ $gameType->name }}">
    </div>
@endif
<div class="py-1 col-md-12">
    <label class="form-label {{ hidden_on_show()}}" > {{ __('Main image') }}</label>
    <br>
    {!! html()->file('image')
        ->class('form-control col '. hidden_on_show())
        ->attribute('placeholder', __('Main image'))
        ->attribute('onchange', 'loadImage(event)') !!}    {{ input_error($errors, 'image') }}
</div>

<div class="py-1 col-md-12">
    <label class="form-label {{ hidden_on_show()}}" > {{ __('Video') }}</label>
    <br>
    {!! html()->file('video')
        ->class('form-control col '. hidden_on_show())
        ->attribute('placeholder', __('Video')) !!}    {{ input_error($errors, 'video') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="type" class="form-label"> {{ __('Type') }}</label>
    {{ html()->select('type', ['1v1' => '1v1', 'group' => __('Group')], old('type', $gameType->type ?? null))
        ->id('type')->class('form-control col select2')->attribute(disable_on_show()) }}
    {{ input_error($errors, 'type') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="home_league_ids" class="form-label"> {{ __('Home page leagues') }}</label>
    {{ html()->multiselect('home_league_ids[]',
            $leagues->pluck('name', 'id'),
            old('home_league_ids', $gameType->home_league_ids ?? [])
        )->id('home_league_ids')->class('form-control col select2')->attribute('multiple', 'multiple')->attribute(disable_on_show()) }}
    {{ input_error($errors, 'home_league_ids') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="name-ar" class="form-label"> {{ __('Name in Arabic') }}</label>
    {!! html()->text('name[ar]')->value(old('name.ar', $gameType ? $gameType->getTranslation('name', 'ar') : null))->id('name-ar')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Name in Arabic')) !!}
    {{ input_error($errors, 'name.ar') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="name-en" class="form-label"> {{ __('Name in English') }}</label>
    {!! html()->text('name[en]')->value(old('name.en', $gameType ? $gameType->getTranslation('name', 'en') : null))->id('name-en')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Name in English')) !!}
    {{ input_error($errors, 'name.en') }}
</div>

<input type="hidden" name="main_text[ar]" id="hidden-main-text-ar">
<div class="form-group py-1 col-md-6" style="margin-bottom: 100px;">
    <label for="main-text-ar" class="form-label"> {{ __('Main text in Arabic') }}</label>
    <div id="main-text-ar" class="quill-editor">{!! old('main_text.ar', $gameType ? $gameType->getTranslation('main_text', 'ar') : '') !!}</div>
    {{ input_error($errors, 'main_text.ar') }}
</div>

<input type="hidden" name="main_text[en]" id="hidden-main-text-en">
<div class="form-group py-1 col-md-6" style="margin-bottom: 100px;">
    <label for="main-text-en" class="form-label"> {{ __('Main text in English') }}</label>
    <div id="main-text-en" class="quill-editor">{!! old('main_text.en', $gameType ? $gameType->getTranslation('main_text', 'en') : '') !!}</div>
    {{ input_error($errors, 'main_text.en') }}
</div>

<input type="hidden" name="sub_text[ar]" id="hidden-sub-text-ar">
<div class="form-group py-1 col-md-6" style="margin-bottom: 100px;">
    <label for="sub-text-ar" class="form-label"> {{ __('Sub text in Arabic') }}</label>
    <div id="sub-text-ar" class="quill-editor">{!! old('sub_text.ar', $gameType ? $gameType->getTranslation('sub_text', 'ar') : '') !!}</div>
    {{ input_error($errors, 'sub_text.ar') }}
</div>

<input type="hidden" name="sub_text[en]" id="hidden-sub-text-en">
<div class="form-group py-1 col-md-6" style="margin-bottom: 100px;">
    <label for="sub-text-en" class="form-label"> {{ __('Sub text in English') }}</label>
    <div id="sub-text-en" class="quill-editor">{!! old('sub_text.en', $gameType ? $gameType->getTranslation('sub_text', 'en') : '') !!}</div>
    {{ input_error($errors, 'sub_text.en') }}
</div>

<div class="clearfix"></div>
@push('footer')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.min.js" integrity="sha512-1nmY9t9/Iq3JU1fGf0OpNCn6uXMmwC1XYX9a6547vnfcjCY1KvU9TE5e8jHQvXBoEH7hcKLIbbOjneZ8HCeNLA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        var loadImage = function(event) {
            var output = document.getElementById('image');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src)
            }
        };
        var loadThumbnail = function(event) {
            var output = document.getElementById('thumbnail');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src)
            }
        };

        $(document).ready(function() {
            var quillOptions = {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'font': [] }],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                        [{ 'align': [] }],
                        ['link', 'image'],
                        ['clean']
                    ]
                }
            };

            var quillMainAr = new Quill('#main-text-ar', quillOptions);
            var quillMainEn = new Quill('#main-text-en', quillOptions);
            var quillSubAr = new Quill('#sub-text-ar', quillOptions);
            var quillSubEn = new Quill('#sub-text-en', quillOptions);

            $('form').on('submit', function() {
                $('#hidden-main-text-ar').val(quillMainAr.root.innerHTML.trim());
                $('#hidden-main-text-en').val(quillMainEn.root.innerHTML.trim());
                $('#hidden-sub-text-ar').val(quillSubAr.root.innerHTML.trim());
                $('#hidden-sub-text-en').val(quillSubEn.root.innerHTML.trim());
            });
        });
    </script>
@endpush
