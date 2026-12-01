@extends('layouts.app')

@section('title', 'User Accounts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">System User Accounts</h3>
        <p class="text-muted small mb-0">Manage access roles for Administrators, Librarians, and Students</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-1"></i>Create New User
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email Address</th>
                    <th>System Role</th>
                    <th>Phone</th>
                    <th>Joined Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>
                        <div class="fw-semibold">
                            <i class="bi bi-person-circle text-muted me-1"></i>{{ $u->name }}
                            @if($u->id === auth()->id())
                                <span class="badge bg-primary-subtle text-primary ms-1">You</span>
                            @endif
                        </div>
                    </td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @if($u->isAdmin())
                            <span class="badge bg-danger"><i class="bi bi-shield-lock-fill me-1"></i>Admin</span>
                        @elseif($u->isLibrarian())
                            <span class="badge bg-primary"><i class="bi bi-person-badge me-1"></i>Librarian</span>
                        @else
                            <span class="badge bg-secondary"><i class="bi bi-mortarboard me-1"></i>Member</span>
                        @endif
                    </td>
                    <td>{{ $u->phone ?? '-' }}</td>
                    <td>{{ $u->created_at->format('M d, Y') }}</td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('users.edit', $u->id) }}" class="btn btn-outline-secondary" title="Edit User">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($u->id !== auth()->id())
                            <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this user account?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Delete User">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="card-footer bg-white">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

