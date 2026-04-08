<tr>
    <td>{{ $messages->firstItem() + $loop->index }}</td>
    <td>{!! $message->title !!}</td>
    <td>{!! $message->meesage !!}</td>
{{--    <td>--}}
{{--        @forelse($message->attachments as $attachment)--}}
{{--            --}}
{{--        @else--}}

{{--        @endforelse--}}
{{--    </td>--}}
</tr>

