<tr>
    <td>{{ $stadiums->firstItem() + $loop->index }}</td>
    @php
        $stadiumImageUrl = url('favicon.ico');
        if (!empty($stadium->image)) {
            $stadiumImageUrl = \Illuminate\Support\Str::startsWith($stadium->image, ['http://', 'https://'])
                ? $stadium->image
                : url(ltrim($stadium->image, '/'));
        }
    @endphp
    <td>
        <img src="{{ $stadiumImageUrl }}" style="width: 100px; height: 100px; border-radius: 12px; border: 2px solid #d5d7dd; object-fit: cover; box-shadow: 0 8px 18px rgba(25,28,30,0.12);" onerror="this.src='{{ url('favicon.ico') }}'">
    </td>
    <td>{{$stadium->name}}</td>
    <td>{{$stadium->city}}</td>
    <td>{{$stadium->country}}</td>
    <td>
        @component('dashboard.master.layout.buttons._points_button',[
                 'route' => route('dashboard.stadiums.map.edit',$stadium->id),
                 'icon' => 'map',
                 'tooltip' => __('Map'),
                  ])
        @endcomponent

        @component('dashboard.master.layout.buttons._edit_button',[
                 'route' => route('dashboard.stadiums.edit',$stadium->id),
                 'tooltip' => __('Edit'),
                  ])
        @endcomponent

        @component('dashboard.master.layout.buttons._delete_button',[
                    'id'=>$stadium->id,
                    'route' => route('dashboard.stadiums.destroy',$stadium->id) ,
                    'tooltip' => __('Delete'),
                     ])
        @endcomponent
    </td>
</tr>
