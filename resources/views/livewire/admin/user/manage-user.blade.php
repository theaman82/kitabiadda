<div class="max-w-7xl mx-auto px-4 py-6">
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('message') }}
        </div>
    @endif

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
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Total Users</p>
        </div>

        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">New Today</p>
            <p class="text-2xl text-gray-800 mt-1"></p>
        </div>

        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Verified Users</p>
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
                        <th class="px-4 py-3 text-left text-sm text-gray-600">Roles</th>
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
                            </td>

                            <!-- Email -->
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">{{ $user->email }}</div>
                                @if($user->email_verified_at)
                                    <div class="text-xs text-green-600">Verified</div>
                                @else
                                    <div class="text-xs text-orange-600">Unverified</div>
                                @endif
                            </td>

                            <!-- Roles -->
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">
                                    {{ $user->roles->pluck('name')->implode(', ') ?: 'No roles' }}
                                </div>
                            </td>

                            <!-- Registration Date -->
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">{{ $user->created_at->format('M j, Y') }}</div>
                            </td>

                            <!-- Actions -->
                            <td class="px-4 py-3 text-right">
                                <div class="flex justify-end gap-2">
                                    <!-- Manage Roles Button -->
                                    <button wire:click="openRoleModal({{ $user->id }})" 
                                            class="px-2 py-1 text-xs text-blue-600 bg-blue-50 rounded border border-blue-200 hover:bg-blue-100 transition-colors">
                                        Manage Roles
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
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                No users found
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

    <!-- Role Management Modal -->
    @if($showRoleModal)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-50">
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                    <div class="absolute right-0 top-0 pr-4 pt-4">
                        <button wire:click="closeRoleModal" type="button" class="rounded-md bg-white text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Close</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                            <h3 class="text-lg font-semibold leading-6 text-gray-900">
                                Manage Roles for {{ $selectedUser?->name }}
                            </h3>
                            <div class="mt-4">
                                <div class="space-y-3">
                                    @foreach($roles as $role)
                                    <label class="flex items-center">
                                        <input type="checkbox" 
                                               wire:model="selectedRoles" 
                                               value="{{ $role->name }}"}"
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <span class="ml-2 text-gray-700">{{ $role->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                        <button wire:click="updateUserRoles" type="button" class="inline-flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:ml-3 sm:w-auto">
                            Save Changes
                        </button>
                        <button wire:click="closeRoleModal" type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>