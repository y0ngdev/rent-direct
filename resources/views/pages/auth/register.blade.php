<x-layouts::auth :title="__('Register')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Create an account')" :description="__('Create your RentDirect account.')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        @php($selectedRole = old('role', request()->query('role') === 'landlord' ? 'landlord' : 'student'))

        <form method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data" class="flex flex-col gap-6" x-data="{ role: @js($selectedRole) }">
            @csrf
            <!-- Role -->
            <flux:select name="role" :label="__('I am a')" x-model="role" required>
                <flux:select.option value="student" :selected="$selectedRole === 'student'">{{ __('FUTA student looking for a home') }}</flux:select.option>
                <flux:select.option value="landlord" :selected="$selectedRole === 'landlord'">{{ __('Landlord with a home to let') }}</flux:select.option>
            </flux:select>

            <!-- Name -->
            <flux:input
                name="name"
                :label="__('Name')"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('Full name')"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Student ID Verification -->
            <fieldset class="flex flex-col gap-6" x-show="role === 'student'" x-bind:disabled="role !== 'student'">
                <legend class="sr-only">{{ __('Student ID verification') }}</legend>

                <flux:input
                    name="matric_number"
                    :label="__('FUTA matric number')"
                    :value="old('matric_number')"
                    type="text"
                    required
                    placeholder="CVE/21/1234"
                />

                <flux:input
                    name="student_id"
                    :label="__('Student ID card (JPG, PNG or PDF, up to 5 MB)')"
                    type="file"
                    accept=".jpg,.jpeg,.png,.pdf"
                    required
                />
            </fieldset>

            <flux:text x-show="role === 'landlord'" x-cloak>
                {{ __('After signing up, send us your NIN, property document and proof of ownership. You can list homes once they are approved.') }}
            </flux:text>

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Password')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Confirm password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Confirm password')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ __('Create account') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
