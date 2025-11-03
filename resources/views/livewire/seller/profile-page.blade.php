<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Profile Settings</h1>
            <p class="text-gray-600">Manage your account information and security</p>
        </div>

        <div class="space-y-6">
            <!-- Profile Information Card -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Profile Information</h2>
                    <p class="text-sm text-gray-600">Update your account's profile information</p>
                </div>
                
                <div class="p-6">
                    @if(session()->has('profile_message'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('profile_message') }}
                    </div>
                    @endif

                    @if(session()->has('profile_error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ session('profile_error') }}
                    </div>
                    @endif

                    <form wire:submit="updateProfile">
                        <div class="grid grid-cols-1 gap-6">
                            <!-- Name Field -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Full Name
                                </label>
                                <input
                                    type="text"
                                    id="name"
                                    wire:model="name"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('name') border-red-500 @enderror"
                                    placeholder="Enter your full name"
                                >
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email Field -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                    Email Address
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    wire:model="email"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('email') border-red-500 @enderror"
                                    placeholder="Enter your email address"
                                >
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-end">
                                <button
                                    type="submit"
                                    wire:loading.attr="disabled"
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <span wire:loading.remove wire:target="updateProfile">
                                        Save Changes
                                    </span>
                                    <span wire:loading wire:target="updateProfile">
                                        <i class="fas fa-spinner fa-spin mr-2"></i>
                                        Saving...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Password Update Card -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Update Password</h2>
                            <p class="text-sm text-gray-600">Ensure your account is using a secure password</p>
                        </div>
                        <button
                            wire:click="togglePasswordForm"
                            class="px-4 py-2 text-blue-600 hover:text-blue-800 font-medium rounded-lg hover:bg-blue-50 transition-colors"
                        >
                            @if($showPasswordForm)
                                Cancel
                            @else
                                Change Password
                            @endif
                        </button>
                    </div>
                </div>

                @if($showPasswordForm)
                <div class="p-6 border-b border-gray-200">
                    @if(session()->has('password_message'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('password_message') }}
                    </div>
                    @endif

                    @if(session()->has('password_error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ session('password_error') }}
                    </div>
                    @endif

                    <form wire:submit="updatePassword">
                        <div class="grid grid-cols-1 gap-6">
                            <!-- Current Password -->
                            <div>
                                <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">
                                    Current Password
                                </label>
                                <input
                                    type="password"
                                    id="current_password"
                                    wire:model="current_password"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('current_password') border-red-500 @enderror"
                                    placeholder="Enter your current password"
                                >
                                @error('current_password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- New Password -->
                            <div>
                                <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">
                                    New Password
                                </label>
                                <input
                                    type="password"
                                    id="new_password"
                                    wire:model="new_password"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('new_password') border-red-500 @enderror"
                                    placeholder="Enter new password"
                                >
                                @error('new_password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">
                                    Password must be at least 8 characters with letters, numbers, and symbols.
                                </p>
                            </div>

                            <!-- Confirm New Password -->
                            <div>
                                <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                                    Confirm New Password
                                </label>
                                <input
                                    type="password"
                                    id="new_password_confirmation"
                                    wire:model="new_password_confirmation"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                    placeholder="Confirm your new password"
                                >
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-end">
                                <button
                                    type="submit"
                                    wire:loading.attr="disabled"
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <span wire:loading.remove wire:target="updatePassword">
                                        Update Password
                                    </span>
                                    <span wire:loading wire:target="updatePassword">
                                        <i class="fas fa-spinner fa-spin mr-2"></i>
                                        Updating...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                @endif

                <!-- Security Tips -->
                <div class="p-6">
                    <h3 class="text-md font-semibold text-gray-900 mb-3">Security Tips</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-start">
                            <i class="fas fa-shield-alt text-green-500 mt-0.5 mr-2"></i>
                            <span>Use a strong, unique password that you don't use elsewhere</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-sync-alt text-blue-500 mt-0.5 mr-2"></i>
                            <span>Change your password regularly for better security</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-lock text-purple-500 mt-0.5 mr-2"></i>
                            <span>Never share your password with anyone</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Account Information Card -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Account Information</h2>
                    <p class="text-sm text-gray-600">Your account details and registration information</p>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Account Created</h3>
                            <p class="text-sm text-gray-900">
                                {{ Auth::user()->created_at->format('F j, Y') }}
                            </p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Last Updated</h3>
                            <p class="text-sm text-gray-900">
                                {{ Auth::user()->updated_at->format('F j, Y \\a\\t g:i A') }}
                            </p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Email Verification</h3>
                            <p class="text-sm">
                                @if(Auth::user()->email_verified_at)
                                    <span class="text-green-600 flex items-center">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        Verified
                                    </span>
                                @else
                                    <span class="text-yellow-600 flex items-center">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                        Not Verified
                                    </span>
                                @endif
                            </p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-2">User ID</h3>
                            <p class="text-sm font-mono text-gray-900">
                                #{{ Auth::user()->id }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Livewire event listeners for better UX
    document.addEventListener('livewire:initialized', () => {
        @this.on('profile-updated', () => {
            // Scroll to top to see success message
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        @this.on('password-updated', () => {
            // Scroll to top to see success message
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });
</script>