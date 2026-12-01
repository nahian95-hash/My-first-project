@extends('layouts.app')

@section('title', 'Issue a Book')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-arrow-up-right-circle me-2 text-primary"></i>Issue Book to Member</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('borrowings.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <!-- Select Member -->
                        <div class="col-12">
                            <label for="member_id" class="form-label fw-semibold">Select Member / Student *</label>
                            <select name="member_id" id="member_id" class="form-select @error('member_id') is-invalid @enderror" required>
                                <option value="">-- Choose Member --</option>
                                @foreach($members as $m)
                                    <option value="{{ $m->id }}" 
                                        {{ (old('member_id', request('member_id')) == $m->id) ? 'selected' : '' }}>
                                        {{ $m->name }} (ID: {{ $m->student_id }}) - Dept: {{ $m->department ?? 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Select Book -->
                        <div class="col-12">
                            <label for="book_id" class="form-label fw-semibold">Select Book to Issue *</label>
                            <select name="book_id" id="book_id" class="form-select @error('book_id') is-invalid @enderror" required>
                                <option value="">-- Choose Available Book --</option>
                                @foreach($books as $b)
                                    <option value="{{ $b->id }}" 
                                        {{ (old('book_id', request('book_id')) == $b->id) ? 'selected' : '' }}>
                                        {{ $b->title }} by {{ $b->author }} ({{ $b->available_copies }} copies left, Rack: {{ $b->rack_number ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Issue Date -->
                        <div class="col-md-6">
                            <label for="issue_date" class="form-label fw-semibold">Issue Date *</label>
                            <input type="date" class="form-control @error('issue_date') is-invalid @enderror" 
                                   id="issue_date" name="issue_date" value="{{ old('issue_date', $defaultIssueDate) }}" required>
                        </div>

                        <!-- Due Date -->
                        <div class="col-md-6">
                            <label for="due_date" class="form-label fw-semibold">Due Date *</label>
                            <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                                   id="due_date" name="due_date" value="{{ old('due_date', $defaultDueDate) }}" required>
                            <small class="text-muted">Standard lending period is 14 days.</small>
                        </div>

                        <!-- Notes -->
                        <div class="col-12">
                            <label for="notes" class="form-label fw-semibold">Issue Notes / Remarks</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="2" placeholder="e.g. Book in good condition...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2-circle me-1"></i>Confirm &amp; Issue Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

