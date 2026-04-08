<table class="table table-striped dataex-html5-selectors">
    <thead>
    <tr>
        <th scope="col">{{__('#') }}</th>
        <th scope="col">{{__('Logo')}}</th>
        <th scope="col">{{__('Name')}}</th>
        <th scope="col">{{__('Nice name')}}</th>
        <th scope="col">{{__('Options')}}</th>
    </thead>
    <tbody>
    @foreach($teams as $team)
        @include('dashboard.teams.partials._table_raw')
    @endforeach
    </tbody>

</table>

{{$teams->appends(request()->except('page'))->links()}}
