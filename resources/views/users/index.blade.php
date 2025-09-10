<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="p-5 bg-white mb-5">
   <div class="text-xl md:text-2xl font-bold text-gray-800 drop-shadow-md"> Admin Dashboard</div>
</div>

<div class="max-w-7xl mx-auto bg-white shadow-lg rounded-lg p-6">

    <h1 class="text-3xl font-bold mb-6 text-gray-800 text-center md:text-left">All Users</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-gray-700 font-semibold whitespace-nowrap">Name</th>
                    <th class="px-4 py-3 text-left text-gray-700 font-semibold whitespace-nowrap">Email</th>
                    <th class="px-4 py-3 text-left text-gray-700 font-semibold whitespace-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap">{{ $user->first_name }} {{ $user->last_name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $user->email }}</td>
                        <td class="px-4 py-3 whitespace-nowrap flex flex-wrap gap-2">
                            <!-- Show -->
                            <a href="{{ route('admin.users.show', $user->id) }}"
                               class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                                Show
                            </a>



                            <!-- Delete -->
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-center text-gray-500">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>



</div>

</body>
</html>
