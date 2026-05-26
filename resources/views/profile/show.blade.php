@extends('layouts.app')
@section('title', 'Profile')
@section('content')
<div class="page-header">
    <div class="page-title">Profile</div>
    <div class="page-subtitle">Manage your account</div>
</div>

<div class="page-body">
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
    <div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <div style="max-width:480px;display:grid;gap:16px;">

        {{-- Avatar --}}
        <div class="card">
            <div style="font-size:13px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:16px;">Profile Picture</div>
            <div class="flex items-center gap-4">
                <img id="avatarPreview" src="{{ $user->avatar_url }}" style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:2px solid var(--border);">
                <div>
                    <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display:none;" onchange="previewAvatar(event)">
                        <label for="avatarInput" class="btn btn-ghost btn-sm" style="cursor:pointer;display:inline-flex;">Upload photo</label>
                        <button type="submit" id="avatarSubmit" class="btn btn-primary btn-sm" style="display:none;">Save</button>
                    </form>
                    <div class="text-xs text-muted mt-2">JPG, PNG, GIF · max 2MB</div>
                </div>
            </div>
        </div>

        {{-- Info --}}
        <div class="card">
            <div style="font-size:13px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:16px;">Account Info</div>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Role</label>
                    <input type="text" class="form-input" value="{{ ucfirst($user->role) }}" disabled style="opacity:.5;">
                </div>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function previewAvatar(event) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('avatarPreview').src = e.target.result;
            document.getElementById('avatarSubmit').style.display = 'inline-flex';
        };
        reader.readAsDataURL(file);
    }
</script>
@endpush
@endsection
