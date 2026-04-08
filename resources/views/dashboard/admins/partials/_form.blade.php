{{--@if($errors->any())--}}
{{--    {!! implode('', $errors->all('<div>:message</div>')) !!}--}}
{{--@endif--}}


@if(isset($admin->image))
    <div class="col-md-12">
        <img id="image" src="{{ url($admin->image) }}" style="width: 100px; margin: 20px;" alt="{{ $admin->name }}" >
    </div>
@else
    <div class="col-md-12">
        <img id="image" src="{{url('favicon.ico')}}" style="width: 100px; margin: 20px;" alt="{{ $admin->name }}">
    </div>
@endif

<div class="py-1 col-md-12">
    <label for="formInputRole" class="form-label {{ hidden_on_show()}}" > {{ __('Image') }}</label>
    <br>
    {!! html()->file('image')
        ->class('form-control col '. hidden_on_show())
        ->attribute('placeholder', __('Image'))
        ->attribute('onchange', 'loadImage(event)') !!}    {{ input_error($errors, 'image') }}
</div>

<div class="form-group py-1 col-md-12">
    <label for="name-ar" class="form-label"> {{ __('Name') }}</label>
    {!! html()->text('name')->id('name-ar')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Name')) !!}
    {{ input_error($errors, 'name') }}
</div>

<div class="form-group py-1 col-md-6">
    <label for="formInputRole"> {{ __('Email') }} </label>
    {!! html()->email('email')->class('form-control col')->attribute(disable_on_show()) !!}
    {{ input_error($errors, 'email') }}
</div>


<div class="form-group py-1 col-md-6 {{ hidden_on_show() }}">
    <label for="formInputRole"> {{ __('Password') }} </label>
    {!! html()->password('password')->class('form-control col') !!}
    {{ input_error($errors, 'password') }}
</div>

<div class="form-group py-1 col-md-6 {{ hidden_on_show() }}">
    <label for="formInputRole"> {{ __('Confirm password') }} </label>
    {!! html()->password('password_confirmation')->class('form-control col') !!}
    {{ input_error($errors, 'password_confirmation') }}
</div>

<div class="form-group py-1 col-md-12 {{hidden_on_show()}}">
    <label for="role"> {{__('Role')}} </label>
    {{ html()->select('role',
                    \Spatie\Permission\Models\Role::pluck('name','name'),$admin->roles->count() > 0 ? $admin->roles()->first()->name : null
                )->id("role")->class('form-control col select2') }}

</div>

@push('footer')
    <script>
        var loadImage = function(event) {
            console.log('image');
            var output = document.getElementById('image');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src) // free memory
            }
        };
    </script>
@endpush
