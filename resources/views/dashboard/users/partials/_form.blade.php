{{--@if($errors->any())--}}
{{--    {!! implode('', $errors->all('<div>:message</div>')) !!}--}}
{{--@endif--}}


<div class="form-group py-1 col-md-12">
    <label for="name" class="form-label"> {{ __('Name') }}</label>
    {!! html()->text('name')->id('name')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Name')) !!}
    {{ input_error($errors, 'name') }}
</div>

<div class="form-group py-1 col-md-12">
    <label for="formInputRole"> {{ __('Email') }} </label>
    {!! html()->email('email')->class('form-control col')->attribute(disable_on_show()) !!}
    {{ input_error($errors, 'email') }}
</div>
<div class="form-group py-1 col-md-12">
    <label for="phone" class="form-label"> {{ __('Phone') }} </label>
    <input type="tel" id="phone" class="form-control col" />
    <input type="hidden" name="phone" id="phone_full" value="{{ old('phone', $user->phone) }}">
    <div id="phone-error" class="text-danger"></div>
    {{ input_error($errors, 'phone') }}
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

@push('footer')
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"
          integrity="sha512-gxWow8Mo6q6pLa1XH/CcH8JyiSDEtiwJV78E+D+QP0EVasFs8wKXq16G8CLD4CJ2SnonHr4Lm/yY2fSI2+cbmw=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"
            integrity="sha512-DNeDhsl+FWnx5B1EQzsayHMyP6Xl/Mg+vcnFPXGNjUZrW28hQaa1+A4qL9M+AiOMmkAhKAWYHh1a+t6qxthzUw=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var input = document.getElementById('phone');
            var fullInput = document.getElementById('phone_full');
            var error = document.getElementById('phone-error');
            if (input) {
                var iti = window.intlTelInput(input, {
                    initialCountry: 'auto',
                    preferredCountries: ['eg','sa','ae','kw','us','gb'],
                    separateDialCode: true,
                    utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js',
                    geoIpLookup: function(callback) {
                        fetch('https://ipinfo.io/json', { headers: { 'Accept': 'application/json' } })
                            .then(function(resp) { return resp.json(); })
                            .then(function(resp) {
                                var countryCode = resp && resp.country ? resp.country : 'us';
                                callback(countryCode);
                            })
                            .catch(function() { callback('us'); });
                    }
                });
                if (fullInput.value) {
                    iti.setNumber(fullInput.value);
                }
                var form = input.closest('form');
                if (form) {
                    form.addEventListener('submit', function (e) {
                        error.textContent = '';
                        if (!iti.isValidNumber()) {
                            e.preventDefault();
                            error.textContent = '{{ __('Invalid phone number') }}';
                        } else {
                            fullInput.value = iti.getNumber();
                        }
                    });
                }
            }
        });
    </script>
@endpush
