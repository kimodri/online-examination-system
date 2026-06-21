@if(session('success'))
    <div class="alert alert--success mb-16" style="background:var(--green-bg,#e6f9f0);color:var(--green-fg,#1a7a4a);border-radius:8px;padding:12px 16px;font-size:13.5px;font-weight:600;">
        {{ session('success') }}
    </div>
@endif

<div class="card card-pad mb-20">
    <h3 style="font-size:16px;margin-bottom:16px;">Account Information</h3>
    <form method="POST" action="{{ route('settings.update') }}">
        @csrf
        <div class="form-row mb-12">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required>
            @error('name') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        <div class="form-row mb-16">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
            @error('email') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>

<div class="card card-pad">
    <h3 style="font-size:16px;margin-bottom:4px;">Change Password</h3>
    <p class="text-xs text-faint mb-16">Leave blank if you don't want to change your password.</p>
    <form method="POST" action="{{ route('settings.update') }}">
        @csrf
        <div class="form-row mb-12">
            <label class="form-label">Current Password</label>
            <input type="password" name="current_password" class="form-control" autocomplete="current-password">
            @error('current_password') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        <div class="form-row mb-12">
            <label class="form-label">New Password</label>
            <input type="password" name="password" class="form-control" autocomplete="new-password">
            @error('password') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        <div class="form-row mb-16">
            <label class="form-label">Confirm New Password</label>
            <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-primary">Update Password</button>
    </form>
</div>
