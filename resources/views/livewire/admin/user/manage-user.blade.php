<div class="p-4">
    <h2 class="text-3xl">Manage Users</h2>
    <div>
        <table class="w-full mt-5">
            <thead>
                <tr>
                    <th class="border px-4 py-2">ID</th>
                    <th class="border px-4 py-2">Name</th>
                    <th class="border px-4 py-2">Email</th>
                    <th class="border px-4 py-2">Created</th>
                    <th class="border px-4 py-2">Actions</th>
                </tr>
            </thead>
            @foreach ($users as $user)
                <tr>
                    <td class="border text-center px-4 py-2">{{ $user->id }}</td>
                    <td class="border text-center px-4 py-2">{{ $user->name }}</td>
                    <td class="border text-center px-4 py-2">{{ $user->email }}</td>
                    <td class="border text-center px-4 py-2">{{ $user->created_at->format('Y-m-d') }}</td>
                    <td class="border text-center px-4 py-2">
                        <!-- Example actions: Edit and Delete -->
                        <button class="bg-red-500 text-white px-3 py-1 rounded">Delete</button>
                    </td>
                </tr>
                
            @endforeach
        </table>
    </div>

</div>