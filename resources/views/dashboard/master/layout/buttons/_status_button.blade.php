<a href="{{isset($route) ? $route : 'javascript:void(0);'}}" data-toggle="tooltip" data-placement="top" title="{{$tooltip}}"
    class="btn btn-icon rounded-circle btn-outline-secondary waves-effect">
    <i data-feather="search"></i> @if(isset($buttonText)) {{$buttonText }} @endif
</a>
