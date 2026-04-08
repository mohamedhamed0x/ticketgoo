<table class="table table-striped dataex-html5-selectors">
    <thead>
    <tr>
        <th scope="col">{{__('#') }}</th>
        <th scope="col">{{__('Image')}}</th>
        <th scope="col">{{__('Name')}}</th>
        <th scope="col">{{__('City')}}</th>
        <th scope="col">{{__('Country')}}</th>
        <th scope="col">{{__('Options')}}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($stadiums as $stadium)
        @include('dashboard.stadiums.partials._table_raw')
    @endforeach
    </tbody>
</table>

{{$stadiums->appends(request()->except('page'))->links()}}
