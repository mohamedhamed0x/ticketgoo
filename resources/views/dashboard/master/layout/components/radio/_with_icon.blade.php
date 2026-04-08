<div class="d-flex flex-column">
    <div class="form-check form-switch form-check-primary">
        <label>{{$label}}</label>
        <input name="{{$name}}" value="{{$value}}" type="checkbox" class="" id="{{$id}}" @if($checked && $checked == 1) checked @endif />
        <label class="form-check-label" for="{{$id}}">
            <span class="switch-icon-left"><i data-feather="check"></i></span>
            <span class="switch-icon-right"><i data-feather="x"></i></span>
        </label>
    </div>
</div>
