<input type="hidden" name="key" value="{{$option->key}}">

<div class="form-group py-1 col-md-12">
    <label for="formInputRole"> {{__($option->key)}} </label>
    @if($option->type === 'boolean')
        {!! html()->select('value', ['1' => __('Yes'), '0' => __('No')], $option->value)->class('form-control col') !!}
    @elseif($option->type === 'textarea')
        {!! html()->textarea('value')->class('form-control col') !!}
    @else
        {!! html()->text('value')->class('form-control col') !!}
    @endif
    {{input_error($errors,'value')}}
</div>
