<tr>
    <td>{{ $admins->firstItem() + $loop->index }}</td>
    <td><img src="{!! $admin->image ?? url('favicon.ico') !!}" style="width: 100px; height: 100px;"></td>
    <td>{!! $admin->name !!}</td>

    <td>
        @component('dashboard.master.layout.buttons._show_button',[
                              'route' => route('dashboard.admins.show',$admin->id),
                              'tooltip' => __('Show ').$admin['name'],
       //                       'buttonText' => __('Show')
                               ])
        @endcomponent
        @component('dashboard.master.layout.buttons._edit_button',[
            'route' => route('dashboard.admins.edit',$admin->id),
            'tooltip' => __('Edit ').$admin['name'],
//            'buttonText' =>__('Edit')
             ])
        @endcomponent

        @component('dashboard.master.layout.buttons._delete_button',[
                    'id'=>$admin->id,
                    'route' => route('dashboard.admins.destroy',$admin->id) ,
                    'tooltip' => __('Delete'),
//                    'buttonText'=>__('Delete')
                     ])
        @endcomponent    </td>


</tr>

