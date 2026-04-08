<tr>
    <td>{!! $loop->index +1 !!}</td>
    <td>{!! __($option->key) !!}</td>
    <td>
        @if($option->type === 'boolean')
            {!! $option->value ? __('Yes') : __('No') !!}
        @else
            {!! $option->value !!}
        @endif
    </td>
    <td>
        @component('dashboard.master.layout.buttons._edit_button',[
            'route' => route('dashboard.system-options.edit',$option->id),
            'tooltip' => __('Edit option'),
             ])
        @endcomponent



    </td>
</tr>

