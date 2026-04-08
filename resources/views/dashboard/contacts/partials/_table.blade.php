<table class="table table-striped dataex-html5-selectors">
    <thead>
    <tr>
        <th scope="col">{{ __('#') }}</th>
        <th scope="col">{{ __('Name') }}</th>
        <th scope="col">{{ __('Email') }}</th>
        <th scope="col">{{ __('Message') }}</th>
        <th scope="col">{{ __('Date') }}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($contacts as $contact)
        @include('dashboard.contacts.partials._table_row')
    @endforeach
    </tbody>
</table>

{{$contacts->appends(request()->except('page'))->links()}}
