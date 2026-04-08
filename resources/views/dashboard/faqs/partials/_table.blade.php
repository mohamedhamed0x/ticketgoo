<table class="table table-striped {{--dataex-html5-selectors--}}">
    <thead>
    <tr>
        <th scope="col">{{__('#') }}</th>
        <th scope="col">{{__('question')}}</th>
        <th scope="col">{{__('Options')}}</th>
    </thead>
    <tbody>
    @forelse($faqs as $faq)
        @include('dashboard.faqs.partials._table_raw')
    @empty
        <tr>
            <td colspan="3" class="text-center">{{__('No data')}}</td>
        </tr>
    @endforelse
    </tbody>

</table>

{{$faqs->appends(request()->except('page'))->links()}}
