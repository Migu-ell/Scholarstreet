@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Activity Logs</h1>
                <p class="text-gray-600">Track all system activities and changes</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('activity.export') }}?{{ http_build_query(request()->query()) }}" 
                   class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export CSV
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Period Selector -->
    <div class="mb-4 flex items-center gap-2">
        <span class="text-sm text-gray-600 font-medium">Statistics Period:</span>
        <div class="inline-flex rounded-lg border border-gray-200 bg-white p-1">
            <a href="{{ route('activity.index', array_merge(request()->query(), ['stats_period' => 'today'])) }}" 
               class="px-3 py-1.5 text-sm font-medium rounded-md transition {{ ($stats['period'] ?? 'today') === 'today' ? 'bg-red-700 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                Today
            </a>
            <a href="{{ route('activity.index', array_merge(request()->query(), ['stats_period' => 'week'])) }}" 
               class="px-3 py-1.5 text-sm font-medium rounded-md transition {{ ($stats['period'] ?? 'today') === 'week' ? 'bg-red-700 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                This Week
            </a>
            <a href="{{ route('activity.index', array_merge(request()->query(), ['stats_period' => 'month'])) }}" 
               class="px-3 py-1.5 text-sm font-medium rounded-md transition {{ ($stats['period'] ?? 'today') === 'month' ? 'bg-red-700 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                This Month
            </a>
            <a href="{{ route('activity.index', array_merge(request()->query(), ['stats_period' => 'all'])) }}" 
               class="px-3 py-1.5 text-sm font-medium rounded-md transition {{ ($stats['period'] ?? 'today') === 'all' ? 'bg-red-700 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                All Time
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Activities</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $stats['total'] }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Created</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['created'] }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Updated</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $stats['updated'] }}</p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-5 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Deleted</p>
                    <p class="text-2xl font-bold text-red-600">{{ $stats['deleted'] }}</p>
                </div>
                <div class="p-3 bg-red-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow mb-6 p-4">
        <form method="GET" action="{{ route('activity.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Subject Type</label>
                <select name="subject_type" class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500">
                    <option value="">All Types</option>
                    <option value="App\Models\Scholar" {{ request('subject_type') == 'App\Models\Scholar' ? 'selected' : '' }}>Scholars</option>
                    <option value="App\Models\Notification" {{ request('subject_type') == 'App\Models\Notification' ? 'selected' : '' }}>Notifications</option>
                    <option value="App\Models\ScholarshipClaim" {{ request('subject_type') == 'App\Models\ScholarshipClaim' ? 'selected' : '' }}>Claims</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Event</label>
                <select name="event" class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500">
                    <option value="">All Events</option>
                    <option value="created" {{ request('event') == 'created' ? 'selected' : '' }}>Created</option>
                    <option value="updated" {{ request('event') == 'updated' ? 'selected' : '' }}>Updated</option>
                    <option value="deleted" {{ request('event') == 'deleted' ? 'selected' : '' }}>Deleted</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">User</label>
                <select name="causer_id" class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500">
                    <option value="">All Users</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('causer_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                <select name="date_range" class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500">
                    <option value="">All Time</option>
                    <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>Today</option>
                    <option value="week" {{ request('date_range') == 'week' ? 'selected' : '' }}>This Week</option>
                    <option value="month" {{ request('date_range') == 'month' ? 'selected' : '' }}>This Month</option>
                </select>
            </div>
            
            <div class="flex items-end gap-2">
                <button type="submit" class="px-4 py-2 bg-red-700 text-white rounded-lg hover:bg-red-800 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter
                </button>
                <a href="{{ route('activity.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Activity Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="p-4 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Recent Activity</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date/Time</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Changes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($activities as $activity)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">
                                {{ $activity->created_at->format('M d, Y') }}<br>
                                <span class="text-xs text-gray-400">{{ $activity->created_at->format('h:i A') }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                @if($activity->causer)
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                            <span class="text-red-600 font-medium text-xs">{{ strtoupper(substr($activity->causer->name, 0, 2)) }}</span>
                                        </div>
                                        <span>{{ $activity->causer->name }}</span>
                                    </div>
                                @else
                                    <span class="text-gray-400">System</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($activity->event === 'created')
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">Created</span>
                                @elseif($activity->event === 'updated')
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">Updated</span>
                                @elseif($activity->event === 'deleted')
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">Deleted</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">{{ ucfirst($activity->event ?? 'unknown') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @php
                                    $subjectType = class_basename($activity->subject_type ?? '');
                                @endphp
                                @if($subjectType === 'Scholar')
                                    <span class="px-2 py-1 text-xs font-medium rounded bg-blue-100 text-blue-800">Scholar</span>
                                @elseif($subjectType === 'Notification')
                                    <span class="px-2 py-1 text-xs font-medium rounded bg-purple-100 text-purple-800">Notification</span>
                                @elseif($subjectType === 'ScholarshipClaim')
                                    <span class="px-2 py-1 text-xs font-medium rounded bg-orange-100 text-orange-800">Claim</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium rounded bg-gray-100 text-gray-800">{{ $subjectType }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 max-w-xs truncate" title="{{ $activity->description }}">
                                {{ $activity->description }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($activity->properties && ($activity->properties->has('old') || $activity->properties->has('attributes')))
                                    <button onclick="showChanges({{ $activity->id }})" class="text-blue-600 hover:text-blue-800 text-xs underline">
                                        View Changes
                                    </button>
                                    <div id="changes-{{ $activity->id }}" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50" onclick="hideChanges({{ $activity->id }})">
                                        <div class="bg-white rounded-xl p-6 max-w-lg w-full mx-4 max-h-[80vh] overflow-y-auto" onclick="event.stopPropagation()">
                                            <div class="flex justify-between items-center mb-4">
                                                <h3 class="text-lg font-semibold">Changes Detail</h3>
                                                <button onclick="hideChanges({{ $activity->id }})" class="text-gray-400 hover:text-gray-600">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>
                                            
                                            {{-- Context Information --}}
                                            <div class="mb-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                                <h4 class="text-sm font-semibold text-gray-700 mb-2">📋 Activity Info</h4>
                                                <div class="text-sm space-y-1">
                                                    <div><span class="font-medium text-gray-600">Date:</span> {{ $activity->created_at->format('M d, Y h:i A') }}</div>
                                                    <div><span class="font-medium text-gray-600">Action by:</span> {{ $activity->causer?->name ?? 'System' }}</div>
                                                    <div><span class="font-medium text-gray-600">Event:</span> <span class="capitalize">{{ $activity->event }}</span></div>
                                                    @php
                                                        $subjectInfo = '';
                                                        try {
                                                            if ($activity->subject) {
                                                                $subjectType = class_basename($activity->subject_type);
                                                                if ($subjectType === 'ScholarshipClaim') {
                                                                    $claim = $activity->subject;
                                                                    $scholarName = 'Scholar';
                                                                    $scholarshipName = 'Scholarship';
                                                                    try {
                                                                        // Get scholar info - prefer scholar record, fallback to user name/email
                                                                        if ($claim->student?->scholar) {
                                                                            $scholarName = $claim->student->scholar->full_name;
                                                                            $scholarshipName = $claim->student->scholar->scholarship_type ?? 'Scholarship';
                                                                        } elseif ($claim->student) {
                                                                            $scholarName = $claim->student->name ?? $claim->student->email ?? 'Scholar';
                                                                        }
                                                                    } catch (\Exception $e) {}
                                                                    $subjectInfo = "{$scholarName} - {$scholarshipName}";
                                                                } elseif ($subjectType === 'Scholar') {
                                                                    $subjectInfo = $activity->subject->full_name ?? 'Scholar';
                                                                } elseif ($subjectType === 'Notification') {
                                                                    $subjectInfo = $activity->subject->subject ?? 'Notification';
                                                                }
                                                            }
                                                        } catch (\Exception $e) {
                                                            $subjectInfo = '';
                                                        }
                                                    @endphp
                                                    @if($subjectInfo)
                                                        <div><span class="font-medium text-gray-600">Subject:</span> {{ $subjectInfo }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            @if($activity->properties->has('old'))
                                                <div class="mb-4">
                                                    <h4 class="text-sm font-medium text-gray-700 mb-2">❌ Old Values:</h4>
                                                    <div class="bg-red-50 rounded p-3 text-sm border border-red-200">
                                                        @foreach($activity->properties['old'] as $key => $value)
                                                            <div class="mb-1"><span class="font-medium text-red-800">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span> <span class="text-red-700">{{ is_array($value) ? json_encode($value) : $value }}</span></div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                            @if($activity->properties->has('attributes'))
                                                <div>
                                                    <h4 class="text-sm font-medium text-gray-700 mb-2">✅ New Values:</h4>
                                                    <div class="bg-green-50 rounded p-3 text-sm border border-green-200">
                                                        @foreach($activity->properties['attributes'] as $key => $value)
                                                            <div class="mb-1"><span class="font-medium text-green-800">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span> <span class="text-green-700">{{ is_array($value) ? json_encode($value) : $value }}</span></div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                No activities recorded yet
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($activities->hasPages())
            <div class="px-4 py-3 border-t">
                {{ $activities->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

<script>
function showChanges(id) {
    document.getElementById('changes-' + id).classList.remove('hidden');
}

function hideChanges(id) {
    document.getElementById('changes-' + id).classList.add('hidden');
}
</script>
@endsection
