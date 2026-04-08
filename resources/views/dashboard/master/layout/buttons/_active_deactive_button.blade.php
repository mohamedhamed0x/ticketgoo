@if($status == 1)
    <a data-bs-toggle="modal" data-bs-target="#active{{$id}}" @if(isset($tooltip) ) {{tooltip($tooltip)}} @endif style="color: #82868c;"  class="btn btn-icon rounded-circle btn-outline-secondary waves-effect @if(isset($class)) {{$class }} @endif" >
        <i data-feather='x-circle'></i> @if(isset($buttonText)) {{$buttonText }} @endif
    </a>
@else
    <a data-bs-toggle="modal" data-bs-target="#active{{$id}}" @if(isset($tooltip) ) {{tooltip($tooltip)}} @endif style="color: #82868c;"  class="btn btn-icon rounded-circle btn-outline-secondary waves-effect @if(isset($class)) {{$class }} @endif" >
        <i data-feather='check-circle'></i> @if(isset($buttonText)) {{$buttonText }} @endif
    </a>
@endif

@push('modals')
    <div class="modal fade" id="active{{$id}}" tabindex="-1" aria-labelledby="addNewCardTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel1">{{__('Change status')}}</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5>{{__('Are you sure you want to change status to ')}}@if($status == 1) {{__('not active')}} @else {{__('Active')}} @endif</h5>
                </div>
                <div class="modal-footer col-12 text-center">
                    <form method="get" action=
                        {{$route}}>
                        {{ csrf_field() }}
                        <button type="submit" class="btn btn-success">{!! __('Change') !!}</button>

                    </form>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{__('Close')}}</button>
                </div>
            </div>
        </div>
    </div>
@endpush
