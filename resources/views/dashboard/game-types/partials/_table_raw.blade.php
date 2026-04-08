<tr>
    <td>{!! $loop->index + 1 !!}</td>
    <td>{{ $gameType->getTranslation('name', 'en') }}</td>
    <td>
        @component('dashboard.master.layout.buttons._edit_button',[
                 'route' => route('dashboard.game-types.edit',$gameType->id),
                 'tooltip' => __('Edit'),
                  ])
        @endcomponent

        @component('dashboard.master.layout.buttons._delete_button',[
                    'id'=>$gameType->id,
                    'route' => route('dashboard.game-types.destroy',$gameType->id) ,
                    'tooltip' => __('Delete'),
                     ])
        @endcomponent
    </td>
</tr>
