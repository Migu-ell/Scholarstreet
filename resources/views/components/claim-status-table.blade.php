@props(['scholars' => [], 'sortField' => 'name', 'sortDirection' => 'asc'])

<div class="overflow-x-auto" x-data="claimStatusTable()" @mount="initializeTable()">
    <!-- Table Controls -->
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="flex-1">
            <h3 class="text-lg font-bold text-gray-900 mb-2">Scholarship Claim Status</h3>
            <p class="text-sm text-gray-600">Track all scholars and their claim statuses</p>
        </div>
        <div class="flex gap-2">
            <select x-model="filters.status" @change="applyFilters()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm bg-white">
                <option value="">All Status</option>
                <option value="claimed">Claimed</option>
                <option value="not-claimed">Not Claimed</option>
                <option value="pending">Pending</option>
            </select>
            <input type="text" x-model="filters.search" @input="applyFilters()" placeholder="Search by name..." class="px-4 py-2 border border-gray-300 rounded-lg text-sm w-48">
        </div>
    </div>

    <!-- Responsive Table -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-left">
                        <a href="#" @click.prevent="sort('name')" class="text-sm font-semibold text-gray-900 hover:text-red-600 flex items-center gap-2">
                            Scholar Name
                            <span x-show="sortField === 'name'" x-text="sortDirection === 'asc' ? '↑' : '↓'" class="text-red-600"></span>
                        </a>
                    </th>
                    <th class="px-6 py-4 text-left hidden md:table-cell">
                        <a href="#" @click.prevent="sort('student_id')" class="text-sm font-semibold text-gray-900 hover:text-red-600 flex items-center gap-2">
                            Student ID
                        </a>
                    </th>
                    <th class="px-6 py-4 text-left hidden lg:table-cell">
                        <a href="#" @click.prevent="sort('scholarship_type')" class="text-sm font-semibold text-gray-900 hover:text-red-600 flex items-center gap-2">
                            Scholarship Type
                            <span x-show="sortField === 'scholarship_type'" x-text="sortDirection === 'asc' ? '↑' : '↓'" class="text-red-600"></span>
                        </a>
                    </th>
                    <th class="px-6 py-4 text-left">
                        <a href="#" @click.prevent="sort('claim_status')" class="text-sm font-semibold text-gray-900 hover:text-red-600 flex items-center gap-2">
                            Status
                            <span x-show="sortField === 'claim_status'" x-text="sortDirection === 'asc' ? '↑' : '↓'" class="text-red-600"></span>
                        </a>
                    </th>
                    <th class="px-6 py-4 text-left hidden sm:table-cell">
                        <a href="#" @click.prevent="sort('amount')" class="text-sm font-semibold text-gray-900 hover:text-red-600 flex items-center gap-2">
                            Amount (₱)
                            <span x-show="sortField === 'amount'" x-text="sortDirection === 'asc' ? '↑' : '↓'" class="text-red-600"></span>
                        </a>
                    </th>
                    <th class="px-6 py-4 text-left hidden lg:table-cell">Claimed At</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="scholar in filteredScholars" :key="scholar.id">
                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-900" x-text="scholar.full_name"></div>
                            <div class="text-xs text-gray-500 md:hidden" x-text="scholar.student_id"></div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 hidden md:table-cell" x-text="scholar.student_id"></td>
                        <td class="px-6 py-4 text-sm text-gray-700 hidden lg:table-cell" x-text="scholar.scholarship_type || 'N/A'"></td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold"
                                :class="{
                                    'bg-green-100 text-green-800': scholar.claim_status === 'claimed',
                                    'bg-red-100 text-red-800': scholar.claim_status === 'not-claimed',
                                    'bg-yellow-100 text-yellow-800': scholar.claim_status === 'pending'
                                }">
                                <i class="fas"
                                   :class="{
                                       'fa-check-circle': scholar.claim_status === 'claimed',
                                       'fa-times-circle': scholar.claim_status === 'not-claimed',
                                       'fa-clock': scholar.claim_status === 'pending'
                                   }"></i>
                                <span x-text="formatStatus(scholar.claim_status)"></span>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 font-semibold hidden sm:table-cell">
                            ₱<span x-text="formatCurrency(scholar.scholarship_amount)"></span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 hidden lg:table-cell" x-text="scholar.claimed_at ? formatDate(scholar.claimed_at) : '—'"></td>
                    </tr>
                </template>
            </tbody>
        </table>
        
        <!-- Empty State -->
        <div x-show="filteredScholars.length === 0" class="px-6 py-12 text-center">
            <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-600">No scholars match your filters</p>
        </div>
    </div>

    <!-- Pagination Info -->
    <div class="mt-4 text-sm text-gray-600 text-center">
        Showing <span x-text="filteredScholars.length"></span> of <span x-text="scholars.length"></span> scholars
    </div>
</div>

<script>
    function claimStatusTable() {
        return {
            scholars: @json($scholars ?? []),
            filteredScholars: [],
            sortField: 'name',
            sortDirection: 'asc',
            filters: {
                status: '',
                search: ''
            },

            initializeTable() {
                this.applyFilters();
            },

            applyFilters() {
                let filtered = this.scholars.filter(scholar => {
                    // Status filter
                    if (this.filters.status && scholar.claim_status !== this.filters.status) {
                        return false;
                    }
                    // Search filter
                    if (this.filters.search) {
                        const search = this.filters.search.toLowerCase();
                        return (
                            scholar.full_name.toLowerCase().includes(search) ||
                            scholar.student_id.toLowerCase().includes(search) ||
                            (scholar.scholarship_type && scholar.scholarship_type.toLowerCase().includes(search))
                        );
                    }
                    return true;
                });

                // Apply sorting
                filtered.sort((a, b) => {
                    let aVal = a[this.sortField];
                    let bVal = b[this.sortField];

                    if (typeof aVal === 'string') {
                        aVal = aVal.toLowerCase();
                        bVal = bVal.toLowerCase();
                    }

                    if (aVal < bVal) return this.sortDirection === 'asc' ? -1 : 1;
                    if (aVal > bVal) return this.sortDirection === 'asc' ? 1 : -1;
                    return 0;
                });

                this.filteredScholars = filtered;
            },

            sort(field) {
                if (this.sortField === field) {
                    this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    this.sortField = field;
                    this.sortDirection = 'asc';
                }
                this.applyFilters();
            },

            formatStatus(status) {
                return {
                    'claimed': 'Claimed',
                    'not-claimed': 'Not Claimed',
                    'pending': 'Pending'
                }[status] || status;
            },

            formatCurrency(amount) {
                return parseFloat(amount).toLocaleString('en-US', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                });
            },

            formatDate(date) {
                if (!date) return '—';
                return new Date(date).toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'short', 
                    day: 'numeric' 
                });
            }
        };
    }
</script>
