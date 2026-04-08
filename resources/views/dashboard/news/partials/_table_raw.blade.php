<tr>
    <td>{{ $loop->index + 1 }}</td>
    <td>{{ $newsItem->title }}</td>
    <td><img src="{{ $newsItem->image }}" style="width: 50px" alt="{{ $newsItem->title }}"></td>
    <td>
        @component('dashboard.master.layout.buttons._edit_button', [
            'route' => route('dashboard.news.edit', $newsItem->id),
            'tooltip' => __('Edit'),
        ])
        @endcomponent
        @component('dashboard.master.layout.buttons._show_button', [
            'route' => route('dashboard.news.comments', $newsItem->id),
            'tooltip' => __('Comments'),
        ])
        @endcomponent
        @component('dashboard.master.layout.buttons._delete_button', [
            'id' => $newsItem->id,
            'route' => route('dashboard.news.destroy', $newsItem->id),
            'tooltip' => __('Delete'),
        ])
        @endcomponent
    </td>
</tr>
