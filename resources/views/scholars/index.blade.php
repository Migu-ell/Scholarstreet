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
<div class="card-modern shadow-md rounded-xl p-6 mb-8">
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
    <div class="card-modern overflow-hidden mb-8" x-data="scholarsTable()" @mount="initializeTable()">
        <table class="table-modern w-full">
            <thead>
                <tr>
                    <th style="width: 40px;"><input type="checkbox" id="tableSelectAll" class="w-4 h-4" onchange="toggleSelectAll(this)"></th>
                    <th class="cursor-pointer hover:bg-gray-100" @click="sort('full_name')">
                        <span class="flex items-center gap-1">
                            Name
                            <span x-show="sortField === 'full_name'" x-text="sortDirection === 'asc' ? '↑' : '↓'" class="text-red-600 font-bold"></span>
                        </span>
                    </th>
                    <th class="cursor-pointer hover:bg-gray-100 hidden md:table-cell" @click="sort('student_id')">
                        <span class="flex items-center gap-1">
                            Student ID
                            <span x-show="sortField === 'student_id'" x-text="sortDirection === 'asc' ? '↑' : '↓'" class="text-red-600 font-bold"></span>
                        </span>
                    </th>
                    <th class="hidden lg:table-cell">Course</th>
                    <th class="cursor-pointer hover:bg-gray-100" @click="sort('scholarship_type')">
                        <span class="flex items-center gap-1">
                            Scholarship
                            <span x-show="sortField === 'scholarship_type'" x-text="sortDirection === 'asc' ? '↑' : '↓'" class="text-red-600 font-bold"></span>
                        </span>
                    </th>
                    <th class="cursor-pointer hover:bg-gray-100 hidden sm:table-cell" @click="sort('scholarship_amount')">
                        <span class="flex items-center gap-1">
                            Amount
                            <span x-show="sortField === 'scholarship_amount'" x-text="sortDirection === 'asc' ? '↑' : '↓'" class="text-red-600 font-bold"></span>
                        </span>
                    </th>
                    <th class="cursor-pointer hover:bg-gray-100" @click="sort('status')">
                        <span class="flex items-center gap-1">
                            Status
                            <span x-show="sortField === 'status'" x-text="sortDirection === 'asc' ? '↑' : '↓'" class="text-red-600 font-bold"></span>
                        </span>
                    </th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="scholar in sortedScholars" :key="scholar.id">
                    <tr class="scholar-row hover:bg-gray-50 transition">
                        <td>
                            <input type="checkbox" class="scholar-checkbox w-4 h-4 cursor-pointer" :value="scholar.id" onchange="updateBulkActions()">
                        </td>
                        <td>
                            <div class="font-semibold text-gray-900" x-text="scholar.full_name"></div>
                            <div class="text-xs text-gray-500 md:hidden" x-text="scholar.email"></div>
                        </td>
                        <td class="hidden md:table-cell text-sm" x-text="scholar.student_id"></td>
                        <td class="hidden lg:table-cell text-sm" x-text="scholar.course"></td>
                        <td class="text-sm" x-text="scholar.scholarship_type || '—'"></td>
                        <td class="font-semibold text-gray-900 hidden sm:table-cell text-sm">
                            <span>₱</span><span x-text="formatCurrency(scholar.scholarship_amount)"></span>
                        </td>
                        <td class="text-sm">
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-semibold"
                                :class="{
                                    'badge-success': scholar.status === 'active',
                                    'badge-info': scholar.status === 'graduated',
                                    'badge-warning': scholar.status === 'suspended',
                                    'badge-danger': scholar.status !== 'active' && scholar.status !== 'graduated' && scholar.status !== 'suspended'
                                }">
                                <i class="fas text-xs"
                                   :class="{
                                       'fa-check-circle': scholar.status === 'active',
                                       'fa-graduation-cap': scholar.status === 'graduated',
                                       'fa-pause-circle': scholar.status === 'suspended',
                                       'fa-times-circle': scholar.status !== 'active' && scholar.status !== 'graduated' && scholar.status !== 'suspended'
                                   }"></i>
                                <span x-text="capitalizeStatus(scholar.status)"></span>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <a :href="'/scholars/' + scholar.id" class="text-blue-600 hover:text-blue-800 font-semibold text-sm" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a :href="'/scholars/' + scholar.id + '/edit'" class="text-yellow-600 hover:text-yellow-800 font-semibold text-sm ml-2" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
        
        <!-- Empty State -->
        <div x-show="sortedScholars.length === 0" class="p-12 text-center">
            <div class="text-6xl mb-4">📚</div>
            <h3 class="heading-secondary mb-2">No Scholars Found</h3>
            <p class="text-muted">No scholars match your current filters.</p>
        </div>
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
    function scholarsTable() {
        return {
            scholars: @json($scholars->items() ?? []),
            sortField: 'full_name',
            sortDirection: 'asc',
            get sortedScholars() {
                return [...this.scholars].sort((a, b) => {
                    let aVal = a[this.sortField];
                    let bVal = b[this.sortField];

                    // Handle numeric fields
                    if (typeof aVal === 'number' && typeof bVal === 'number') {
                        return this.sortDirection === 'asc' ? aVal - bVal : bVal - aVal;
                    }

                    // Handle string fields
                    if (typeof aVal === 'string' && typeof bVal === 'string') {
                        aVal = aVal.toLowerCase();
                        bVal = bVal.toLowerCase();
                        if (aVal < bVal) return this.sortDirection === 'asc' ? -1 : 1;
                        if (aVal > bVal) return this.sortDirection === 'asc' ? 1 : -1;
                    }
                    return 0;
                });
            },

            initializeTable() {
                // Table initialized
            },

            sort(field) {
                if (this.sortField === field) {
                    this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    this.sortField = field;
                    this.sortDirection = 'asc';
                }
            },

            formatCurrency(amount) {
                return parseFloat(amount).toLocaleString('en-US', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                });
            },

            capitalizeStatus(status) {
                return status.charAt(0).toUpperCase() + status.slice(1);
            }
        };
    }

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
