@extends('layouts.main-dashboard')

@section('title', 'CertChain - Users')
@section('page-title', 'Users')
@section('page-subtitle', 'Manage registered users and their access roles')

@section('style')
.page-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
.users-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px;}
.role-badge{
  display:inline-flex;align-items:center;gap:5px;
  height:22px;padding:0 9px;border-radius:99px;font-size:11px;font-weight:600;
}
.role-admin{background:#EFF5FF;color:#1D4ED8;}
.role-registrar{background:#ECFDF5;color:#047857;}
.role-viewer{background:#F1F5F9;color:#475569;}
.user-cell{display:flex;align-items:center;gap:10px;}
.user-avatar-lg{
  width:34px;height:34px;border-radius:99px;
  background:linear-gradient(135deg,#2563EB,#6FA0F8);
  color:#fff;display:grid;place-items:center;font-weight:600;font-size:12px;flex-shrink:0;
}
.actions-cell{display:flex;gap:6px;justify-content:flex-end;}
.modal-overlay{
  display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);
  backdrop-filter:blur(4px);z-index:100;align-items:center;justify-content:center;
}
.modal-overlay.open{display:flex;}
.modal{
  background:var(--surface);border-radius:20px;padding:32px;
  width:100%;max-width:480px;box-shadow:0 24px 64px rgba(15,23,42,.18);
}
.modal-title{font-size:17px;font-weight:600;margin-bottom:4px;}
.modal-sub{font-size:13px;color:var(--text-3);margin-bottom:24px;}
.modal-footer{display:flex;gap:10px;justify-content:flex-end;margin-top:24px;}
@endsection

@section('content')

<div class="page-header">
  <div>
    <div style="font-size:13px;color:var(--text-3);">
      {{ $users->count() }} user{{ $users->count() !== 1 ? 's' : '' }} registered
    </div>
  </div>
  <button class="btn btn-primary" onclick="document.getElementById('add-user-modal').classList.add('open')">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
    Add User
  </button>
</div>

<!-- STAT CARDS -->
<div class="users-stats">
  <div class="stat-card">
    <div class="stat-top">
      <div class="stat-icon" style="background:var(--blue-50);color:var(--blue-600);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="8" r="3.5"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.5"/><path d="M21 19.5c0-2.5-1.7-4.5-4-5"/></svg>
      </div>
    </div>
    <div class="stat-label">Total Users</div>
    <div class="stat-value">{{ $users->count() }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-top">
      <div class="stat-icon" style="background:#EFF5FF;color:#1D4ED8;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l2 7h7l-6 4 2 7-5-4-5 4 2-7-6-4h7z"/></svg>
      </div>
    </div>
    <div class="stat-label">Admins</div>
    <div class="stat-value">{{ $users->where('role', 'admin')->count() }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-top">
      <div class="stat-icon" style="background:var(--emerald-50);color:var(--emerald-600);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
      </div>
    </div>
    <div class="stat-label">Registrars</div>
    <div class="stat-value">{{ $users->where('role', 'registrar')->count() }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-top">
      <div class="stat-icon" style="background:var(--slate-100);color:var(--slate-600);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
      </div>
    </div>
    <div class="stat-label">This Month</div>
    <div class="stat-value">{{ $usersThisMonth }}</div>
  </div>
</div>

<!-- USERS TABLE -->
<div class="card table-card">
  <div class="table-head-row">
    <div>
      <div class="card-title">All Users</div>
      <div class="card-sub">Registered accounts and their permissions</div>
    </div>
    <div style="display:flex;gap:8px;">
      <button class="btn btn-ghost btn-sm">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 5h18l-7 9v6l-4-2v-4L3 5z"/></svg>
        Filter
      </button>
    </div>
  </div>
  <table>
    <thead>
      <tr>
        <th>User</th>
        <th>Email</th>
        <th>Role</th>
        <th>Joined</th>
        <th>Status</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @forelse($users as $user)
      <tr>
        <td>
          <div class="user-cell">
            <div class="user-avatar-lg">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
            <div>
              <div style="font-weight:600;font-size:13px;">{{ $user->name }}</div>
            </div>
          </div>
        </td>
        <td style="color:var(--text-2);font-size:13px;">{{ $user->email }}</td>
        <td>
          <span class="role-badge role-{{ $user->role ?? 'viewer' }}">
            {{ ucfirst($user->role ?? 'viewer') }}
          </span>
        </td>
        <td style="color:var(--text-3);font-size:13px;">{{ $user->created_at->format('M d, Y') }}</td>
        <td>
          <span class="badge badge-success">
            <span class="badge-dot"></span>Active
          </span>
        </td>
        <td>
          <div class="actions-cell">
            <button class="btn btn-secondary btn-sm">Edit</button>
            @if($user->id !== auth()->id())
            <button class="btn btn-danger btn-sm">Remove</button>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="6" style="text-align:center;padding:40px;color:var(--text-3);">
          No users found.
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

<!-- ADD USER MODAL -->
<div class="modal-overlay" id="add-user-modal" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="modal">
    <div class="modal-title">Add New User</div>
    <div class="modal-sub">Create an account and assign a role</div>

    <div class="grid-2">
      <div class="field">
        <label class="field-label">Full Name</label>
        <input class="input" placeholder="John Doe"/>
      </div>
      <div class="field">
        <label class="field-label">Role</label>
        <select class="select">
          <option value="viewer">Viewer</option>
          <option value="registrar">Registrar</option>
          <option value="admin">Admin</option>
        </select>
      </div>
    </div>
    <div class="field">
      <label class="field-label">Email Address</label>
      <input class="input" type="email" placeholder="user@university.edu"/>
    </div>
    <div class="grid-2">
      <div class="field">
        <label class="field-label">Password</label>
        <input class="input" type="password" placeholder="••••••••"/>
      </div>
      <div class="field">
        <label class="field-label">Confirm Password</label>
        <input class="input" type="password" placeholder="••••••••"/>
      </div>
    </div>

    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="document.getElementById('add-user-modal').classList.remove('open')">Cancel</button>
      <button class="btn btn-primary">Create User</button>
    </div>
  </div>
</div>

@endsection
