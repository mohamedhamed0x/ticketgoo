<table class="table table-striped {{--dataex-html5-selectors--}}">
    <thead>
    <tr>
        <th scope="col">{{__('#') }}</th>
        <th scope="col">{{__('Name')}}</th>
        <th scope="col">{{__('Account created at')}}</th>
        <th scope="col">{{__('Phone')}}</th>
        <th scope="col">{{__('ُEmail')}}</th>
        <th style="width: 300px;" scope="col">{{__('Options')}}</th>
    </thead>
    <tbody>
    @forelse($users as $user)
        @include('dashboard.users.partials._table_raw')
    @empty
        <tr>
            <td colspan="4" class="text-center">{{__('No data')}}</td>
        </tr>
    @endforelse
    </tbody>

</table>

{{$users->appends(request()->except('page'))->links()}}
