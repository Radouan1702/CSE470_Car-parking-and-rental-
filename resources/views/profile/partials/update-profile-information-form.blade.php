@if (session('status') === 'profile-updated')
    <div class="alert alert-success">
        Profile updated successfully.
    </div>
@endif

<form method="post" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required>
        @error('name')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-primary" type="submit">
        <i class="fas fa-save mr-1"></i>Save Changes
    </button>
</form>



