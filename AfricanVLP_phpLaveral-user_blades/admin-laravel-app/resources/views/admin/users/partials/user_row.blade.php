<tr>
    <td>{{ $user->id }}</td>
    <td>{{ $user->first_name }} {{ $user->last_name }}</td>
    <td>{{ $user->email }}</td>
    <td>{{ $user->country->name ?? '—' }}</td>
    <td>{{ $user->city->name ?? '—' }}</td>
    <td>{{ ucfirst($user->status) }}</td>
    <td>{{ $user->is_admin ? 'Yes' : 'No' }}</td>
    <td>
        <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600 hover:underline">View</a>
        <a href="{{ route('admin.users.edit', $user) }}" class="ml-2 text-green-600 hover:underline">Edit</a>
        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="ml-2 text-red-600 hover:underline" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
        </form>
    </td>
</tr>
