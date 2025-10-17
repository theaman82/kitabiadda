<div class="max-w-7xl mx-auto px-4 py-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl text-gray-800">Manage Users</h1>
            <p class="text-gray-600 text-sm mt-1">Manage and monitor all registered users</p>
        </div>

        <!-- Search -->
        <div class="w-full sm:w-64">
            <input type="search"
                wire:model.live="search"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                placeholder="Search users...">
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Total Users</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $totalUsers }}</p>
        </div>

        <!-- Add more stat cards here if needed -->
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Active Users</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $activeUsers ?? 0 }}</p>
        </div>

        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">New Today</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $newUsersToday ?? 0 }}</p>
        </div>

        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Verified</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $verifiedUsers ?? 0 }}</p>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white border border-gray-300 rounded overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-300">
                        <th class="px-4 py-3 text-left text-sm text-gray-600">User</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600">Email</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600">Status</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600">Registered</th>
                        <th class="px-4 py-3 text-right text-sm text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300">
                    @forelse ($users as $user)
                        <tr class="hover:bg-gray-50">
                            <!-- User Info -->
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">{{ $user->name }}</div>
                                <div class="text-xs text-gray-500">ID: {{ $user->id }}</div>
                            </td>

                            <!-- Email -->
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">{{ $user->email }}</div>
                                @if($user->email_verified_at)
                                    <div class="text-xs text-green-600 mt-1">Verified</div>
                                @else
                                    <div class="text-xs text-orange-600 mt-1">Unverified</div>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="px-4 py-3">
                                <span class="inline-block px-2 py-1 text-xs bg-green-100 text-green-800 rounded border border-green-300">
                                    Active
                                </span>
                            </td>

                            <!-- Registration Date -->
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">{{ $user->created_at->format('M j, Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $user->created_at->format('g:i A') }}</div>
                            </td>

                            <!-- Actions -->
                            <td class="px-4 py-3 text-right">
                                <div class="flex justify-end gap-2">
                                    <!-- View Button -->
                                    <button class="px-2 py-1 text-xs text-blue-600 bg-blue-50 rounded border border-blue-200 hover:bg-blue-100 transition-colors">
                                        View
                                    </button>

                                    <!-- Delete Button -->
                                    <button wire:click="deleteUser({{ $user->id }})"
                                            wire:confirm="Are you sure you want to delete this user?"
                                            class="px-2 py-1 text-xs text-red-600 bg-red-50 rounded border border-red-200 hover:bg-red-100 transition-colors">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center">
                                <div class="text-gray-500">
                                    <p class="text-lg text-gray-800">No users found</p>
                                    <p class="text-sm mt-1">No users match your search criteria</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
            <div class="px-4 py-3 border-t border-gray-300 bg-gray-50">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>