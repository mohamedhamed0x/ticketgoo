<table class="table table-striped dataex-html5-selectors">
    <thead>
    <tr>
        <th scope="col">{{__('#') }}</th>
        <th scope="col">{{ __('Name') }}</th>
        <th scope="col">{{ __('Date') }}</th>
        <th scope="col">{{ __('League') }}</th>
        <th scope="col">{{ __('Stadium') }}</th>
        <th scope="col">{{ __('Hot') }}</th>
        <th scope="col">{{ __('Options') }}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($events as $event)
        @include('dashboard.events.partials._table_raw')
    @endforeach
    </tbody>
</table>

{{ $events->links() }}
