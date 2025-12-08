<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" id="registrationForm">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Phone -->
        <div class="mt-4">
            <x-input-label for="phone" :value="__('Phone (Optional)')" />
            <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" autocomplete="tel" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- Address -->
        <div class="mt-4">
            <x-input-label for="address" :value="__('Address (Optional)')" />
            <textarea id="address" name="address" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" rows="2">{{ old('address') }}</textarea>
            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        <!-- Role Selection -->
        <div class="mt-4">
            <x-input-label for="role_id" :value="__('I want to register as')" />
            <select id="role_id" name="role_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required onchange="toggleProviderFields()">
                <option value="">Select Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }} data-role-name="{{ $role->name }}">
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('role_id')" class="mt-2" />
        </div>

        <!-- Provider Type (shown only when provider role is selected) -->
        <div class="mt-4" id="providerFields" style="display: none;">
            <x-input-label for="provider_type" :value="__('Provider Type')" />
            <select id="provider_type" name="provider_type" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                <option value="">Select Provider Type</option>
                <option value="parking" {{ old('provider_type') == 'parking' ? 'selected' : '' }}>Parking Space Provider</option>
                <option value="vehicle" {{ old('provider_type') == 'vehicle' ? 'selected' : '' }}>Vehicle Rental Provider</option>
                <option value="both" {{ old('provider_type') == 'both' ? 'selected' : '' }}>Both</option>
            </select>
            <x-input-error :messages="$errors->get('provider_type')" class="mt-2" />
            <p class="text-sm text-gray-600 mt-1">As a provider, your account will require admin verification before you can list services.</p>
        </div>

        <input type="hidden" name="is_provider" id="is_provider" value="0">

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>

    <script>
        function toggleProviderFields() {
            const roleSelect = document.getElementById('role_id');
            const selectedOption = roleSelect.options[roleSelect.selectedIndex];
            const roleName = selectedOption.getAttribute('data-role-name');
            const providerFields = document.getElementById('providerFields');
            const isProviderInput = document.getElementById('is_provider');
            const providerTypeSelect = document.getElementById('provider_type');

            if (roleName === 'provider') {
                providerFields.style.display = 'block';
                providerTypeSelect.required = true;
                isProviderInput.value = '1';
            } else {
                providerFields.style.display = 'none';
                providerTypeSelect.required = false;
                isProviderInput.value = '0';
            }
        }

        // Check on page load in case of validation errors
        document.addEventListener('DOMContentLoaded', function() {
            toggleProviderFields();
        });
    </script>
</x-guest-layout>
