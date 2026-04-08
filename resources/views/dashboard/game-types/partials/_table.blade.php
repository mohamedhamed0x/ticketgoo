<table class="table table-striped dataex-html5-selectors">
    <thead>
    <tr>
        <th scope="col">{{__('#') }}</th>
        <th scope="col">{{__('Name')}}</th>
        <th scope="col">{{__('Options')}}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($gameTypes as $gameType)
        @include('dashboard.game-types.partials._table_raw')
    @endforeach
    </tbody>
</table>
