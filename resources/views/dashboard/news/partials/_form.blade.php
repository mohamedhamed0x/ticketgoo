@if($errors->any())
    {!! implode('', $errors->all('<div>:message</div>')) !!}
@endif

@push('header')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.snow.css" integrity="sha512-ggYQiYwuFFyThzEv6Eo6g/uPLis4oUynsE88ovEde5b2swycOh9SlAI8FL/cL2AkGGNnWADPXcX2UnPIJS2ozw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.core.css" integrity="sha512-a7lWBqHHHcLWWynFie8nxZ2haAUHs34w7XiVra9AjlL+/XpDK1GOAGfzcAoLW978tD8/fym7JYxDxg8uPszyfw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

@if(isset($news->image))
    <div class="col-md-12">
        <img id="image" src="{{ url($news->image) }}" style="width: 100px; margin: 20px;" alt="{{ $news->title }}">
    </div>
@else
    <div class="col-md-12">
        <img id="image" src="{{ url('favicon.ico') }}" style="width: 100px; margin: 20px;" alt="preview">
    </div>
@endif

<div class="py-1 col-md-12">
    <label for="image" class="form-label {{ hidden_on_show() }}"> {{ __('Image') }}</label>
    <br>
    {!! html()->file('image')
        ->class('form-control col '. hidden_on_show())
        ->attribute('placeholder', __('Image'))
        ->attribute('onchange', 'loadImage(event)') !!}
    {{ input_error($errors, 'image') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="title-ar" class="form-label"> {{ __('Title in Arabic') }}</label>
    {!! html()->text('title[ar]')->value($news ? $news->getTranslation('title', 'ar') : null)->id('title-ar')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Title in Arabic')) !!}
    {{ input_error($errors, 'title.ar') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="title-en" class="form-label"> {{ __('Title in English') }}</label>
    {!! html()->text('title[en]')->value($news ? $news->getTranslation('title', 'en') : null)->id('title-en')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Title in English')) !!}
    {{ input_error($errors, 'title.en') }}
</div>

<input type="hidden" name="description[ar]" id="hidden-description-ar">
<input type="hidden" name="description[en]" id="hidden-description-en">

<div class="form-group py-1 col-md-6" style="margin-bottom: 100px;">
    <label for="description-ar" class="form-label"> {{ __('Description in Arabic') }}</label>
    <div id="description-ar" class="quill-editor">{!! $news ? $news->getTranslation('description', 'ar') : '' !!}</div>
    {{ input_error($errors, 'description.ar') }}
</div>

<div class="form-group py-1 col-md-6" style="margin-bottom: 100px;">
    <label for="description-en" class="form-label"> {{ __('Description in English') }}</label>
    <div id="description-en" class="quill-editor">{!! $news ? $news->getTranslation('description', 'en') : '' !!}</div>
    {{ input_error($errors, 'description.en') }}
</div>

<div class="clearfix"></div>

<div class="form-group py-1 col-md-6">
    <label for="reading_time" class="form-label">{{ __('Minutes to read') }}</label>
    {!! html()->number('reading_time')->value($news->reading_time)->id('reading_time')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Minutes to read')) !!}
    {{ input_error($errors, 'reading_time') }}
</div>

@push('footer')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.min.js" integrity="sha512-1nmY9t9/Iq3JU1fGf0OpNCn6uXMmwC1XYX9a6547vnfcjCY1KvU9TE5e8jHQvXBoEH7hcKLIbbOjneZ8HCeNLA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        var loadImage = function(event) {
            var output = document.getElementById('image');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src);
            }
        };

        $(document).ready(function() {
            var quillAr = new Quill('#description-ar', {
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
                        ['clean'],
                    ]
                }
            });

            var quillEn = new Quill('#description-en', {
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
                        ['clean'],
                    ]
                }
            });

            $('form').on('submit', function() {
                $('#hidden-description-ar').val(quillAr.root.innerHTML.trim());
                $('#hidden-description-en').val(quillEn.root.innerHTML.trim());
            });
        });
    </script>
@endpush

