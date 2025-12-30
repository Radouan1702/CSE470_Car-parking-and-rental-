@if (session('status') === 'password-updated')
    <div class="alert alert-success">
        Password updated successfully.
    </div>
@endif

<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="mb-3">
        <label class="form-label">Current Password</label>
        <input name="current_password" type="password" class="form-control" required autocomplete="current-password">
        @error('current_password', 'updatePassword')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">New Password</label>
        <input name="password" type="password" class="form-control" required autocomplete="new-password">
        @error('password', 'updatePassword')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Confirm New Password</label>
        <input name="password_confirmation" type="password" class="form-control" required autocomplete="new-password">
    </div>

    <button class="btn btn-success" type="submit">
        <i class="fas fa-key mr-1"></i>Update Password
    </button>
</form>



