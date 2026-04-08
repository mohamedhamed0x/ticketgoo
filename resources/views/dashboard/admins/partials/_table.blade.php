<table class="table table-striped {{--dataex-html5-selectors--}}">
    <thead>
    <tr>
        <th scope="col">{{__('#') }}</th>
        <th scope="col">{{__('Image')}}</th>
        <th scope="col">{{__('Name')}}</th>
        <th scope="col">{{__('Options')}}</th>
    </thead>
    <tbody>
    @forelse($admins as $admin)
        @include('dashboard.admins.partials._table_raw')
    @empty
        <tr>
            <td colspan="4" class="text-center">{{__('No data')}}</td>
        </tr>
    @endforelse
    </tbody>

</table>

{{$admins->appends(request()->except('page'))->links()}}
