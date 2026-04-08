<x-layouts.app>
    <div data-otp="{{ session('otp_required') ? 1 : 0 }}" class="bg-white text-[#191c1e] font-['Inter']">
        @yield('content')
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" integrity="sha512-gxWow8Mo6q6pLa1XH/CcH8JyiSDEtiwJV78E+D+QP0EVasFs8wKXq16G8CLD4CJ2SnonHr4Lm/yY2fSI2+cbmw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js" integrity="sha512-DNeDhsl+FWnx5B1EQzsayHMyP6Xl/Mg+vcnFPXGNjUZrW28hQaa1+A4qL9M+AiOMmkAhKAWYHh1a+t6qxthzUw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var input = document.getElementById('register_phone');
                var fullInput = document.getElementById('register_phone_full');
                var error = document.getElementById('register-phone-error');
                if (input && fullInput && error && window.intlTelInput) {
                    var iti = window.intlTelInput(input, {
                        initialCountry: 'auto',
                        preferredCountries: ['eg', 'sa', 'ae', 'kw', 'us', 'gb'],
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
</x-layouts.app>
