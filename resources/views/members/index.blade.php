@extends('layouts.app')

@section('title', 'Members Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Library Members</h3>
        <p class="text-muted small mb-0">Register and manage students and faculty members</p>
    </div>
    <a href="{{ route('members.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Add New Member
    </a>
</div>

<!-- Search & Filter Bar -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('members.index') }}" class="row g-2 align-items-center">
            <div class="col-md-7">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" 
                           placeholder="Search by name, student ID, department, or phone..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('members.index') }}" class="btn btn-outline-danger" title="Clear Filters">
                    <i class="bi bi-x-lg"></i>
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Member Details</th>
                    <th>Department</th>
                    <th>Phone / Contact</th>
                    <th>Borrowed Books</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr>
                    <td class="fw-bold text-primary">
                        <a href="{{ route('members.show', $member->id) }}" class="text-decoration-none">
                            {{ $member->student_id }}
                        </a>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $member->name }}</div>
                        <div class="small text-muted">{{ $member->email ?? 'No email' }}</div>
                    </td>
                    <td>{{ $member->department ?? 'General' }}</td>
                    <td>{{ $member->phone }}</td>
                    <td>
                        @if($member->borrowings_count > 0)
                            <span class="badge bg-warning text-dark">{{ $member->borrowings_count }} active loans</span>
                        @else
                            <span class="badge bg-light text-muted border">None</span>
                        @endif
                    </td>
                    <td>
                        @if($member->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @elseif($member->status === 'inactive')
                            <span class="badge bg-secondary">Inactive</span>
                        @else
                            <span class="badge bg-danger">Suspended</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('members.show', $member->id) }}" class="btn btn-outline-primary" title="View Profile">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('members.edit', $member->id) }}" class="btn btn-outline-secondary" title="Edit Member">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('members.destroy', $member->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this member?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" title="Delete Member">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No members found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($members->hasPages())
    <div class="card-footer bg-white">
        {{ $members->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

