

<a href="{{isset($route) ? $route : 'javascript:void(0);'}}"
   @if(isset($tooltip) ) {{tooltip($tooltip)}} @endif class="btn btn-icon rounded-circle btn-outline-secondary waves-effect">
    <i data-feather="{{$icon ?? 'circle'}}"></i> @if(isset($buttonText)) {{$buttonText }} @endif
</a>
