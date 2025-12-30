<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium">Delete Account</h2>
        <p class="mt-1 text-sm text-gray-600">Once your account is deleted, there is no going back. Please be certain.</p>
    </header>

    <button
        x-data
        x-on:click="$dispatch('open-modal', 'confirm-user-deletion')"
        class="btn btn-danger"
    >{{ __('Delete Account') }}</button>

    <!-- Delete User Confirmation Modal -->
    <div x-show="open && openModal == 'confirm-user-deletion'" class="fixed z-50 inset-0 overflow-y-auto" style="display:none;">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="open && openModal == 'confirm-user-deletion'" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" style="display:none;"></div>

            <div x-show="open && openModal == 'confirm-user-deletion'" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:w-full sm:max-w-lg" style="display:none;">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        {{ __('Delete Account') }}
                    </h3>
                    <div class="mt-2">
                        <p class="text-sm text-gray-500">
                            {{ __('Are you sure you want to delete your account? Once deleted, all of its resources and data will be permanently deleted.') }}
                        </p>
                    </div>

                    <div class="mt-6">
                        <label for="password" class="block font-medium text-gray-700">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="mt-1 block w-full form-control"
                            placeholder="{{ __('Password') }}"
                        />
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <form id="delete-form" method="post" action="{{ route('profile.destroy') }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                            {{ __('Delete Account') }}
                        </button>
                    </form>
                    <button type="button" x-on:click="openModal = null" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        {{ __('Cancel') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
