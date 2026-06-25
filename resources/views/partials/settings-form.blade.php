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
