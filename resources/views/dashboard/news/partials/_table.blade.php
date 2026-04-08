<table class="table table-striped dataex-html5-selectors">
    <thead>
    <tr>
        <th scope="col">{{ __('#') }}</th>
        <th scope="col">{{ __('Title') }}</th>
        <th scope="col">{{ __('Image') }}</th>
        <th scope="col">{{ __('Options') }}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($news as $item)
        @include('dashboard.news.partials._table_raw', ['newsItem' => $item])
    @endforeach
    </tbody>
</table>
