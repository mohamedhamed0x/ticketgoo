<tr>
    <td>{{ $faqs->firstItem() + $loop->index }}</td>
    <td>{!! $faq->question !!}</td>

    <td>
        @component('dashboard.master.layout.buttons._show_button',[
                              'route' => route('dashboard.faqs.show',$faq->id),
                              'tooltip' => __('Show '.$faq['name']),
       //                       'buttonText' => __('Show')
                               ])
        @endcomponent
        @component('dashboard.master.layout.buttons._edit_button',[
            'route' => route('dashboard.faqs.edit',$faq->id),
            'tooltip' => __('Edit '.$faq['name']),
//            'buttonText' =>__('Edit')
             ])
            @endcomponent

        @component('dashboard.master.layout.buttons._delete_button',[
                    'id'=>$faq->id,
                    'route' => route('dashboard.faqs.destroy',$faq->id) ,
                    'tooltip' => __('Delete'),
//                    'buttonText'=>__('Delete')
                     ])
            @endcomponent    </td>


</tr>

