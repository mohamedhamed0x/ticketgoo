<tr>
    <td>{{ $teams->firstItem() + $loop->index }}</td>
    @php
        $teamImageUrl = url('favicon.ico');
        if (!empty($team->image)) {
            $teamImageUrl = \Illuminate\Support\Str::startsWith($team->image, ['http://', 'https://'])
                ? $team->image
                : url(ltrim($team->image, '/'));
        }
    @endphp
    <td><img src="{{ $teamImageUrl }}" style="width: 100px; height: 100px;" onerror="this.src='{{ url('favicon.ico') }}'"></td>
    <td>{{$team->name}}</td>
    <td>{{$team->nice_name}}</td>
    <td>
        @component('dashboard.master.layout.buttons._edit_button',[
                 'route' => route('dashboard.teams.edit',$team->id),
                 'tooltip' => __('Edit'),
                  ])
        @endcomponent

        @component('dashboard.master.layout.buttons._delete_button',[
                    'id'=>$team->id,
                    'route' => route('dashboard.teams.destroy',$team->id) ,
                    'tooltip' => __('Delete'),
                     ])
        @endcomponent
    </td>
</tr>
