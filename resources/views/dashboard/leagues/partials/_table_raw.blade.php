<tr>
{{--    <td>{!! $loop->index +1 !!}</td>--}}
    <td>{{ $leagues->firstItem() + $loop->index }}</td>
    @php
        $leagueImageUrl = url('favicon.ico');
        if (!empty($league->image)) {
            $leagueImageUrl = \Illuminate\Support\Str::startsWith($league->image, ['http://', 'https://'])
                ? $league->image
                : url(ltrim($league->image, '/'));
        }
    @endphp
    <td>
        <img src="{{ $leagueImageUrl }}" style="width: 100px; height: 100px; border-radius: 12px; border: 2px solid #d5d7dd; object-fit: cover; box-shadow: 0 8px 18px rgba(25,28,30,0.12);" onerror="this.src='{{ url('favicon.ico') }}'">
    </td>

    <td>{{$league->name}}</td>
    <td>{{$league->nice_name}}</td>
{{--    <td>{!! $league->title !!}</td>--}}

    <td>
        @component('dashboard.master.layout.buttons._edit_button',[
                 'route' => route('dashboard.leagues.edit',$league->id),
                 'tooltip' => __('Edit'),
     //            'buttonText' =>__('Edit')
                  ])
        @endcomponent


        @component('dashboard.master.layout.buttons._delete_button',[
                    'id'=>$league->id,
                    'route' => route('dashboard.leagues.destroy',$league->id) ,
                    'tooltip' => __('Delete'),

//                    'buttonText'=>__('Delete')
                     ])
        @endcomponent
    </td>
</tr>
