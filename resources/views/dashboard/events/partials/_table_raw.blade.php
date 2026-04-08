<tr>
    <td>{{ $events->firstItem() + $loop->index }}</td>
    <td>{{ $event->name }}</td>
    <td>{{ $event->full_date }}</td>
    <td>{{ optional($event->league)->name }}</td>
    <td>{{ optional($event->stadium)->name }}</td>
    <td>
        @if($event->is_hot)
            <span class="badge badge-success">{{ __('Hot') }}</span>
        @else
            <span class="badge badge-secondary">{{ __('Normal') }}</span>
        @endif
    </td>
    <td>
        <form method="POST" action="{{ route('dashboard.events.toggle-hot', $event) }}" style="display:inline-block;">
            @csrf
            <button type="submit" class="btn btn-icon rounded-circle {{ $event->is_hot ? 'btn-outline-danger' : 'btn-outline-warning' }} waves-effect" title="{{ $event->is_hot ? __('Remove hot') : __('Make hot') }}">
                <i data-feather="{{ $event->is_hot ? 'x' : 'star' }}"></i>
            </button>
        </form>

        @component('dashboard.master.layout.buttons._show_button', [
            'route' => route('dashboard.events.tickets.index', $event->id),
            'tooltip' => __('Tickets'),
            'buttonText' => __('Tickets'),
        ])
        @endcomponent

        @component('dashboard.master.layout.buttons._edit_button', [
            'route' => route('dashboard.events.edit', $event->id),
            'tooltip' => __('Edit'),
        ])
        @endcomponent

        @component('dashboard.master.layout.buttons._delete_button', [
            'id' => $event->id,
            'route' => route('dashboard.events.destroy', $event->id),
            'tooltip' => __('Delete'),
        ])
        @endcomponent
    </td>
</tr>
