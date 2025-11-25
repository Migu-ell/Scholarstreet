@extends('layouts.admin')

@section('title', 'Scholars - ScholarStreet')

@section('content')
<style>
    .filter-input, .filter-select {
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        padding: 0.625rem 1rem;
        font-size: 0.95rem;
        background: white;
        transition: all 0.2s ease;
    }
    
    .filter-input:focus, .filter-select:focus {
        outline: none;
        border-color: #C62828;
        box-shadow: 0 0 0 3px rgba(198, 40, 40, 0.1);
    }
    
    .filter-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 500;
    }
</style>

<!-- Breadcrumb -->
<div class="breadcrumb-modern mb-8">
    <span class="active">Scholars</span>
</div>

<!-- Page Header -->
<div class="mb-8">
    <div class="flex items-center justify-between mb-2">
        <h1 class="heading-primary flex items-center gap-3">
            <i class="fas fa-graduation-cap text-red-600"></i>
            Scholars Management
        </h1>
        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">
            <i class="fas fa-users mr-1"></i>{{ $scholars->total() }} Total
        </span>
    </div>
    <p class="text-muted">Manage BSU scholars, scholarships, and track academic progress</p>
</div>

<!-- Action Buttons -->
<div class="flex flex-wrap gap-3 mb-8">
    <a href="{{ route('scholars.create') }}" class="btn-primary">
        <i class="fas fa-plus"></i>Add Scholar
    </a>
    <a href="{{ route('scholars.import') }}" class="btn-secondary">
        <i class="fas fa-file-csv"></i>Import CSV
    </a>
    <a href="{{ route('notifications.create') }}" class="btn-secondary">
        <i class="fas fa-envelope"></i>Send Notification
    </a>
</div>

<!-- Search & Filter Panel -->
<div class="card-modern p-6 mb-8">
    <form method="GET" action="{{ route('scholars.index') }}" class="space-y-4">
        <!-- Search Bar -->
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" placeholder="Search by name, student ID, or email..." 
                       value="{{ request('search') }}" 
                       class="filter-input w-full">
            </div>
            <button type="submit" class="btn-primary whitespace-nowrap">
                <i class="fas fa-search"></i>Search
            </button>
            <a href="{{ route('scholars.index') }}" class="btn-secondary whitespace-nowrap">
                <i class="fas fa-redo"></i>Clear
            </a>
        </div>

        <!-- Filter Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="text-sm font-semibold text-gray-700 mb-2 block">Status</label>
                <select name="status" onchange="this.form.submit()" class="filter-select w-full">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="graduated" {{ request('status') === 'graduated' ? 'selected' : '' }}>Graduated</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700 mb-2 block">Scholarship</label>
                <select name="scholarship_type" onchange="this.form.submit()" class="filter-select w-full">
                    <option value="">All Types</option>
                    @foreach($scholarshipTypes as $type)
                        <option value="{{ $type }}" {{ request('scholarship_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700 mb-2 block">Year Level</label>
                <select name="year_level" onchange="this.form.submit()" class="filter-select w-full">
                    <option value="">All Years</option>
                    <option value="1" {{ request('year_level') === '1' ? 'selected' : '' }}>1st Year</option>
                    <option value="2" {{ request('year_level') === '2' ? 'selected' : '' }}>2nd Year</option>
                    <option value="3" {{ request('year_level') === '3' ? 'selected' : '' }}>3rd Year</option>
                    <option value="4" {{ request('year_level') === '4' ? 'selected' : '' }}>4th Year</option>
                    <option value="5" {{ request('year_level') === '5' ? 'selected' : '' }}>5th Year</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700 mb-2 block">Sort By</label>
                <select name="sort_by" onchange="this.form.submit()" class="filter-select w-full">
                    <option value="created_at" {{ $sortBy === 'created_at' ? 'selected' : '' }}>Recently Added</option>
                    <option value="full_name" {{ $sortBy === 'full_name' ? 'selected' : '' }}>Name</option>
                    <option value="student_id" {{ $sortBy === 'student_id' ? 'selected' : '' }}>Student ID</option>
                    <option value="scholarship_amount" {{ $sortBy === 'scholarship_amount' ? 'selected' : '' }}>Amount</option>
                    <option value="start_date" {{ $sortBy === 'start_date' ? 'selected' : '' }}>Start Date</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700 mb-2 block">Order</label>
                <select name="sort_dir" onchange="this.form.submit()" class="filter-select w-full">
                    <option value="desc" {{ $sortDir === 'desc' ? 'selected' : '' }}>Newest First</option>
                    <option value="asc" {{ $sortDir === 'asc' ? 'selected' : '' }}>Oldest First</option>
                </select>
            </div>
        </div>

        <!-- Active Filters -->
        @if(request('search') || request('status') || request('scholarship_type') || request('year_level'))
            <div class="pt-4 border-t border-gray-200">
                <p class="text-xs font-semibold text-gray-600 mb-2">Active Filters:</p>
                <div class="flex flex-wrap gap-2">
                    @if(request('search'))
                        <span class="filter-badge bg-red-100 text-red-700">
                            <i class="fas fa-search"></i>{{ request('search') }}
                        </span>
                    @endif
                    @if(request('status'))
                        <span class="filter-badge bg-blue-100 text-blue-700">
                            Status: {{ ucfirst(request('status')) }}
                        </span>
                    @endif
                    @if(request('scholarship_type'))
                        <span class="filter-badge bg-green-100 text-green-700">
                            {{ request('scholarship_type') }}
                        </span>
                    @endif
                    @if(request('year_level'))
                        <span class="filter-badge bg-purple-100 text-purple-700">
                            Year {{ request('year_level') }}
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </form>
</div>

@if($scholars->count() > 0)
    <!-- Bulk Actions Panel -->
    <div id="bulkActionsSection" class="hidden card-modern p-4 mb-6 bg-blue-50 border-l-4 border-blue-500">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="text-sm font-semibold">
                <i class="fas fa-check-square mr-2 text-blue-600"></i>
                <span id="selectedCount">0</span> scholar(s) selected
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" class="btn-success" onclick="confirmBulkAction('graduate')">
                    <i class="fas fa-book-reader"></i>Mark Graduated
                </button>
                <button type="button" class="btn-danger" onclick="confirmBulkAction('delete')">
                    <i class="fas fa-trash"></i>Delete
                </button>
                <button type="button" class="btn-secondary" onclick="clearSelection()">
                    <i class="fas fa-times"></i>Clear
                </button>
            </div>
        </div>
    </div>

    <!-- Select All -->
    <div class="card-modern p-3 mb-6 flex items-center gap-3 bg-gray-50 border-l-4 border-gray-300">
        <input type="checkbox" id="selectAllCheckbox" class="w-4 h-4 cursor-pointer" onchange="toggleSelectAll(this)">
        <label for="selectAllCheckbox" class="text-sm font-medium cursor-pointer">Select All Scholars</label>
    </div>

    <form id="bulkActionForm" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="scholar_ids" id="scholarIds">
        <input type="hidden" name="action" id="actionType">
    </form>

    <!-- Scholars Table -->
    <div class="card-modern overflow-hidden mb-8">
        <table class="table-modern">
            <thead>
                <tr>
                    <th style="width: 40px;"><input type="checkbox" id="tableSelectAll" class="w-4 h-4" onchange="toggleSelectAll(this)"></th>
                    <th>Name</th>
                    <th>Student ID</th>
                    <th>Course</th>
                    <th>Scholarship</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($scholars as $scholar)
                    <tr class="scholar-row">
                        <td>
                            <input type="checkbox" class="scholar-checkbox w-4 h-4 cursor-pointer" value="{{ $scholar->id }}" onchange="updateBulkActions()">
                        </td>
                        <td>
                            <div class="font-semibold text-gray-900">{{ $scholar->full_name }}</div>
                            <div class="text-xs text-gray-500">{{ $scholar->email }}</div>
                        </td>
                        <td>{{ $scholar->student_id }}</td>
                        <td>{{ $scholar->course }}</td>
                        <td>{{ $scholar->scholarship_type ?? '—' }}</td>
                        <td class="font-semibold text-gray-900">₱{{ number_format($scholar->scholarship_amount, 2) }}</td>
                        <td>
                            @if($scholar->status == 'active')
                                <span class="badge-success"><i class="fas fa-check-circle mr-1"></i>Active</span>
                            @elseif($scholar->status == 'graduated')
                                <span class="badge-info"><i class="fas fa-graduation-cap mr-1"></i>Graduated</span>
                            @elseif($scholar->status == 'suspended')
                                <span class="badge-warning"><i class="fas fa-pause-circle mr-1"></i>Suspended</span>
                            @else
                                <span class="badge-danger"><i class="fas fa-times-circle mr-1"></i>{{ ucfirst($scholar->status) }}</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <a href="{{ route('scholars.show', $scholar) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('scholars.edit', $scholar) }}" class="text-yellow-600 hover:text-yellow-800 font-semibold text-sm ml-2" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $scholars->links() }}
    </div>
@else
    <!-- Empty State -->
    <div class="card-modern p-12 text-center">
        <div class="text-6xl mb-4">📚</div>
        <h3 class="heading-secondary mb-2">No Scholars Found</h3>
        <p class="text-muted mb-6">Start managing BSU scholars by adding your first record to the system.</p>
        <a href="{{ route('scholars.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i>Add First Scholar
        </a>
    </div>
@endif

<script>
    function toggleSelectAll(checkbox) {
        const checkboxes = document.querySelectorAll('.scholar-checkbox');
        checkboxes.forEach(cb => cb.checked = checkbox.checked);
        updateBulkActions();
    }

    function updateBulkActions() {
        const checkboxes = document.querySelectorAll('.scholar-checkbox:checked');
        const selectedCount = checkboxes.length;
        document.getElementById('selectedCount').textContent = selectedCount;
        document.getElementById('bulkActionsSection').classList.toggle('hidden', selectedCount === 0);
    }

    function clearSelection() {
        document.querySelectorAll('.scholar-checkbox').forEach(cb => cb.checked = false);
        document.getElementById('tableSelectAll').checked = false;
        updateBulkActions();
    }

    function confirmBulkAction(action) {
        const checkboxes = document.querySelectorAll('.scholar-checkbox:checked');
        const ids = Array.from(checkboxes).map(cb => cb.value);

        if (ids.length === 0) {
            alert('Please select at least one scholar.');
            return;
        }

        const message = action === 'graduate' 
            ? `Mark ${ids.length} scholar(s) as graduated?`
            : `Delete ${ids.length} scholar(s)? This cannot be undone.`;

        if (confirm(message)) {
            document.getElementById('scholarIds').value = ids.join(',');
            document.getElementById('actionType').value = action;
            document.getElementById('bulkActionForm').action = action === 'graduate' 
                ? '{{ route("scholars.bulk-graduate") }}'
                : '{{ route("scholars.bulk-delete") }}';
            document.getElementById('bulkActionForm').submit();
        }
    }
</script>
@endsection
