<a data-bs-toggle="modal" data-bs-target="#delete{{$id}}" @if(isset($tooltip) ) {{tooltip($tooltip)}} @endif style="color: #82868c;"  class="btn btn-icon rounded-circle btn-outline-secondary waves-effect @if(isset($class)) {{$class }} @endif" >
    <i data-feather="trash"></i> @if(isset($buttonText)) {{$buttonText }} @endif

</a>
@push('modals')
    <div class="modal fade" id="delete{{$id}}" tabindex="-1" aria-labelledby="addNewCardTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel1">{{__('Delete record')}}</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5>{{__('Are you sure you want to delete record ?')}}</h5>
                </div>
                <div class="modal-footer col-12 text-center">
                    <form method="POST" action=
                        {{$route}}>
                        {{ method_field('DELETE') }}
                        {{ csrf_field() }}
                        <button type="submit" class="btn btn-danger">{!! __('Delete') !!}</button>

                    </form>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{__('Close')}}</button>
                </div>
            </div>
        </div>
    </div>

{{--    <!-- Modal -->--}}
{{--    <div class="modal fade text-left" id="delete{{$id}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">--}}
{{--        <div class="modal-dialog modal-dialog-scrollable" role="document">--}}
{{--            <div class="modal-content">--}}
{{--                <div class="modal-header">--}}
{{--                    <h4 class="modal-title" id="myModalLabel1">{{__('Delete record')}}</h4>--}}
{{--                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">--}}
{{--                        <span aria-hidden="true">&times;</span>--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--                <div class="modal-body">--}}
{{--                    <h5>{{__('Are you sure you want to delete record ?')}}</h5>--}}
{{--                </div>--}}
{{--                <div class="modal-footer">--}}
{{--                    <form method="POST" action=--}}
{{--                        {{$route}}>--}}
{{--                        {{ method_field('DELETE') }}--}}
{{--                        {{ csrf_field() }}--}}
{{--                        <button type="submit" class="btn btn-danger">{!! __('Delete') !!}</button>--}}

{{--                    </form>--}}
{{--                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">{{__('Close')}}</button>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    <!-- Modal -->--}}



@endpush
