<tr>
    <td>{!! $loop->index +1 !!}</td>
    <td>
        <a target="_blank" href="{{ route('pages.show', $page) }}">
            {{ $page->title }}
        </a>
    </td>
    <td>
        @component('dashboard.master.layout.buttons._edit_button',[
                 'route' => route('dashboard.pages.edit',$page->id),
                 'tooltip' => __('Edit'),
     //            'buttonText' =>__('Edit')
                  ])
        @endcomponent


        @component('dashboard.master.layout.buttons._delete_button',[
                    'id'=>$page->id,
                    'route' => route('dashboard.pages.destroy',$page->id) ,
                    'tooltip' => __('Delete'),

//                    'buttonText'=>__('Delete')
                     ])
        @endcomponent
    </td>
</tr>

