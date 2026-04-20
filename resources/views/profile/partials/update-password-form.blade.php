<div class="container">
    <div class="row layout-top-spacing">
    <div class="row">
    <div class="col-lg-6 col-md-10 col-12">
        <div class="statbox widget box box-shadow">
            <div class="widget-header">
                <div class="row">
                    <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                        <h4 class="form-custom-label">Ändern Sie Ihr Passwort</h4>
                    </div>
                </div>
            </div>
            <div class="widget-content widget-content-area">
                <form method="post" action="{{ route('user-password.update') }}" class="mt-6 space-y-6">
                    @csrf
                    @method('put')

                    <div class="form-group">
                        <label for="update_password_current_password" class="form-custom-label">{{ __('Current Password') }}</label>
                        <input
                            type="password"
                            id="update_password_current_password"
                            name="current_password"
                            class="form-control @error('current_password', 'updatePassword') is-invalid @enderror mt-1 block w-full"
                            autocomplete="current-password"
                        >
                        @error('current_password', 'updatePassword')
                        <div class="mt-2 text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="update_password_password" class="form-custom-label">{{ __('New Password') }}</label>
                        <input
                            type="password"
                            id="update_password_password"
                            name="password"
                            class="form-control @error('password', 'updatePassword') is-invalid @enderror mt-1 block w-full"
                            autocomplete="new-password"
                        >
                        @error('password', 'updatePassword')
                        <div class="mt-2 text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="update_password_password_confirmation" class="form-custom-label">{{ __('Confirm Password') }}</label>
                        <input
                            type="password"
                            id="update_password_password_confirmation"
                            name="password_confirmation"
                            class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror mt-1 block w-full"
                            autocomplete="new-password"
                        >
                        @error('password_confirmation', 'updatePassword')
                        <div class="mt-2 text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="flex items-center gap-4">
                        <input type="submit" name="time" class="mt-4 mb-4 btn btn-primary">
                        @if (session('status') === 'password-updated')
                            <p>
                                {{ __('Passwort erfolgreich aktualisiert') }}
                            </p>
                        @endif
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
</div>
</div>











{{--
<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('user-password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 5000)"
                    class="text-sm text-blue-950 font-bold"
                >{{ __('Passwort erfolgreich aktualisiert') }}</p>
            @endif
        </div>
    </form>
</section>
--}}
