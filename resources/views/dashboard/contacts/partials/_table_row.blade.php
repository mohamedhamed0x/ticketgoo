<tr>
    <td>{{ $contacts->firstItem() + $loop->index }}</td>
    <td>{{ $contact->name }}</td>
    <td>{{ $contact->email }}</td>
    <td>{{ $contact->message }}</td>
    <td>{{ $contact->created_at }}</td>
</tr>
