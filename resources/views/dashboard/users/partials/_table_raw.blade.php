<tr>
    <td>{{ $users->firstItem() + $loop->index }}</td>
    <td>{!! $user->name ?? '---'!!}</td>
    <td>{!! $user->created_at->format('Y-m-d') !!}</td>
    <td>{!! $user->full_phone !!}</td>
    <td>{!! $user->email ?? '---' !!}</td>

    <td>
        @component('dashboard.master.layout.buttons._show_button',[
                       'route' => route('dashboard.users.show',$user->id),
                       'tooltip' => __('Show ').$user['name'],
//                       'buttonText' => __('Show')
                        ])
        @endcomponent
        @component('dashboard.master.layout.buttons._edit_button',[
            'route' => route('dashboard.users.edit',$user->id),
            'tooltip' => __('Edit ').$user['name'],
//            'buttonText' =>__('Edit')
             ])
        @endcomponent

        @component('dashboard.master.layout.buttons._delete_button',[
                    'id'=>$user->id,
                    'route' => route('dashboard.users.destroy',$user->id) ,
                    'tooltip' => __('Delete'),
//                    'buttonText'=>__('Delete')
                     ])
        @endcomponent
    </td>


</tr>

