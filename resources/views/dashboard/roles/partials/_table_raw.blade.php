<tr>
    <td>{!! $loop->index +1 !!}</td>
        <td>{{$role->name}}</td>

    <td>



@can('edit roles')
        @component('dashboard.master.layout.buttons._edit_button',[
            'route' => route('dashboard.roles.edit',$role->id),
            'tooltip' => __('Edit').' '.$role['name'],
//            'buttonText' =>__('Edit')
             ])
        @endcomponent
        @endcan

        @can('delete roles')
            @component('dashboard.master.layout.buttons._delete_button',[
                        'id'=>$role->id,
                        'route' => route('dashboard.roles.destroy',$role->id) ,
                        'tooltip' => __('Delete')
                         ])
            @endcomponent
            @endcan


</td>
</tr>

