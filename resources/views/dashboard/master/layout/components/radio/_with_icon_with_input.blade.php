<div class="mb-1 row align-items-center">
    <div class="col-sm-2">
        <div class="d-flex flex-column">

            <div class="form-check form-switch form-check-primary">
                <label><img src="{{$image}}" style="width: 20px;">{{$label}}</label>
                <input name="{{$name}}[{{$id}}][checked]" value="{{$value}}" type="checkbox" class="" id="component{{$id}}" @if($checked && $checked == 1) checked @endif />
                <label class="form-check-label" for="component{{$id}}">
                    <span class="switch-icon-left"><i data-feather="check"></i></span>
                    <span class="switch-icon-right"><i data-feather="x"></i></span>
                </label>
            </div>

        </div>
    </div>
    <div class="col-sm-10">
        <input value="{{$countValue}}" id="number{{$id}}" class="form-control col" name="{{$name}}[{{ $id }}][number]" type="number" placeholder="{{$label . ' ' .__('number')}} ">
    </div>
</div>
@push('footer')
    <script>
        $(document).ready(function() {
            function toggleNumberInput() {
                if ($('#component{{$id}}').is(':checked')) {
                    $('#number{{$id}}').removeAttr('disabled');
                } else {
                    $('#number{{$id}}').attr('disabled', true);
                }
            }

            // Run the toggle function on page load
            toggleNumberInput();

            // Add event listener for checkbox change
            $('#component{{$id}}').change(function() {
                toggleNumberInput();
            });
        });
    </script>
@endpush
