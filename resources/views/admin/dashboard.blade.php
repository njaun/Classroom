@extends('layouts.app')
@section('title', 'Admin')
@section('content')
<div class="page-header">
    <div class="page-title">Admin</div>
    <div class="page-subtitle">Manage users and view activity</div>
</div>

<div class="page-body">
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
    <div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    {{-- Users table --}}
    <div style="font-size:13px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:12px;">Users ({{ $users->count() }})</div>

    <div class="card" style="padding:0;overflow:hidden;margin-bottom:32px;">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <img src="{{ $u->avatar_url }}" style="width:28px;height:28px;border-radius:50%;object-fit:cover;">
                            <span class="text-sm font-semibold">{{ $u->name }}</span>
                        </div>
                    </td>
                    <td class="text-sm text-muted">{{ $u->email }}</td>
                    <td>
                        <span class="badge badge-{{ $u->role }}">{{ $u->role }}</span>
                    </td>
                    <td class="text-sm text-muted">{{ $u->created_at->format('M j, Y') }}</td>
                    <td>
                        <button onclick="openEditModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ $u->email }}', '{{ $u->role }}')" class="btn btn-ghost btn-sm">Edit</button>
                        @if($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.delete', $u) }}" style="display:inline;" onsubmit="return confirm('Delete {{ $u->name }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Action History --}}
    <div style="font-size:13px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:12px;">Action History</div>

    <div class="card" style="padding:0;overflow:hidden;">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Action</th>
                    <th>Description</th>
                    <th>IP</th>
                    <th>When</th>
                </tr>
            </thead>
            <tbody>
                @foreach($history as $h)
                <tr>
                    <td class="text-sm">{{ $h->user?->name ?? '(deleted)' }}</td>
                    <td><span class="font-mono" style="font-size:12px;color:var(--muted);">{{ $h->action }}</span></td>
                    <td class="text-sm text-muted">{{ $h->description }}</td>
                    <td class="text-xs text-muted font-mono">{{ $h->ip_address }}</td>
                    <td class="text-xs text-muted">{{ $h->created_at->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Edit user modal --}}
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:500;align-items:center;justify-content:center;">
    <div class="card" style="width:100%;max-width:440px;margin:20px;">
        <div style="font-size:16px;font-weight:600;margin-bottom:20px;">Edit User</div>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Name</label>
                <input type="text" name="name" id="editName" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="editEmail" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" id="editRole" class="form-select">
                    <option value="student">Student</option>
                    <option value="teacher">Teacher</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">New Password <span style="color:var(--muted);font-weight:400;">(leave blank to keep)</span></label>
                <input type="password" name="password" class="form-input" placeholder="Min. 8 characters">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" onclick="closeEditModal()" class="btn btn-ghost">Cancel</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openEditModal(id, name, email, role) {
        document.getElementById('editForm').action = '/admin/users/' + id;
        document.getElementById('editName').value = name;
        document.getElementById('editEmail').value = email;
        document.getElementById('editRole').value = role;
        document.getElementById('editModal').style.display = 'flex';
    }
    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) closeEditModal();
    });
</script>
@endpush
@endsection
