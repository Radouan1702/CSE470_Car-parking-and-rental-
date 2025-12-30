<p class="text-muted">
    Once your account is deleted, all of its resources and data will be permanently deleted.
    Please enter your password to confirm you would like to permanently delete your account.
</p>

<form method="post" action="{{ route('profile.destroy') }}">
    @csrf
    @method('delete')

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" required autocomplete="current-password">
        @error('password', 'userDeletion')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-danger" type="submit" onclick="return confirm('Are you sure you want to delete your account?')">
        <i class="fas fa-trash mr-1"></i>Delete Account
    </button>
</form>



