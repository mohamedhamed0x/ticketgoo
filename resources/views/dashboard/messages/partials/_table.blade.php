<table class="table table-striped dataex-html5-selectors">
    <thead>
    <tr>
        <th scope="col">{{__('#') }}</th>
        <th scope="col">{{__('Title')}}</th>
        <th scope="col">{{__('Message')}}</th>
{{--        <th scope="col">{{__('Attachments')}}</th>--}}
    </thead>
    <tbody>
    @foreach($messages as $message)
        @include('dashboard.messages.partials._table_raw')
    @endforeach
    </tbody>

</table>

{{$messages->appends(request()->except('page'))->links()}}
