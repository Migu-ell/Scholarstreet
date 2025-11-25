@extends('layouts.admin')

@section('title', 'Notifications - ScholarStreet')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb-modern mb-8">
    <span class="active">Notifications</span>
</div>

<!-- Page Header -->
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="heading-primary flex items-center gap-3 mb-2">
            <i class="fas fa-bell text-red-600"></i>
            Notification Center
        </h1>
        <p class="text-muted">Manage notifications, track delivery, and send messages to scholars</p>
    </div>
    <a href="{{ route('notifications.create') }}" class="btn-primary">
        <i class="fas fa-plus"></i>New Notification
    </a>
</div>

<div class="card-modern overflow-hidden">
    <!-- Bulk Actions Panel -->
    <div id="bulkNotificationsActions" class="hidden p-4 bg-blue-50 border-b border-blue-200">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="text-sm font-semibold">
                <i class="fas fa-check-square mr-2 text-blue-600"></i>
                <span id="selectedNotificationsCount">0</span> notification(s) selected
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" class="btn-danger" onclick="confirmBulkDelete()">
                    <i class="fas fa-trash"></i>Delete Selected
                </button>
                <button type="button" class="btn-secondary" onclick="clearNotificationSelection()">
                    <i class="fas fa-times"></i>Clear
                </button>
            </div>
        </div>
    </div>

    <form id="bulkNotificationsForm" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="notification_ids" id="notificationIdsInput">
    </form>

    <table class="table-modern">
        <thead>
            <tr>
                <th style="width: 40px;"><input type="checkbox" id="selectAllNotifications" class="w-4 h-4 cursor-pointer" onchange="toggleSelectAllNotifications(this)"></th>
                <th>Subject</th>
                <th>Type</th>
                <th>Recipients</th>
                <th>Status</th>
                <th>Sent Date</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($notifications as $notification)
                <tr class="notification-row">
                    <td>
                        <input type="checkbox" class="notification-checkbox w-4 h-4 cursor-pointer" value="{{ $notification->id }}" onchange="updateNotificationSelection()">
                    </td>
                    <td>
                        <div class="font-semibold text-gray-900">{{ Str::limit($notification->subject, 50) }}</div>
                        <div class="text-xs text-gray-500 mt-1">{{ Str::limit($notification->message, 80) }}</div>
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            @if($notification->type === 'email')
                                <span class="badge-info"><i class="fas fa-envelope mr-1"></i>Email</span>
                            @elseif($notification->type === 'sms')
                                <span class="badge-success"><i class="fas fa-sms mr-1"></i>SMS</span>
                            @else
                                <span class="badge-warning"><i class="fas fa-envelope-open mr-1"></i>Both</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="font-semibold text-gray-900">
                            {{ is_array($notification->recipients) ? count($notification->recipients) : 0 }}
                        </span>
                    </td>
                    <td>
                        @if($notification->status === 'sent')
                            <span class="badge-success"><i class="fas fa-check-circle mr-1"></i>Sent</span>
                        @elseif($notification->status === 'failed')
                            <span class="badge-danger"><i class="fas fa-times-circle mr-1"></i>Failed</span>
                        @elseif($notification->status === 'pending')
                            <span class="badge-warning"><i class="fas fa-clock mr-1"></i>Pending</span>
                        @else
                            <span class="badge-info"><i class="fas fa-paper-plane mr-1"></i>{{ ucfirst($notification->status) }}</span>
                        @endif
                    </td>
                    <td>{{ $notification->sent_at ? $notification->sent_at->format('M d, Y H:i') : '—' }}</td>
                    <td style="text-align: center;">
                        <button type="button"
                                data-notification-id="{{ $notification->id }}" 
                                data-notification-subject="{{ $notification->subject }}"
                                class="view-recipients-btn text-blue-600 hover:text-blue-800 font-semibold text-sm"
                                title="View Recipients">
                            <i class="fas fa-users"></i>
                        </button>
                        <form action="{{ route('notifications.destroy', $notification) }}" method="POST" class="inline" onsubmit="return confirm('Delete this notification?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm ml-2" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-12 text-center">
                        <div class="text-4xl mb-4">📭</div>
                        <p class="text-gray-600 font-medium">No notifications yet</p>
                        <p class="text-sm text-gray-500">Start sending messages to scholars</p>
                        <a href="{{ route('notifications.create') }}" class="btn-primary mt-4 inline-flex">
                            <i class="fas fa-plus"></i>Create Notification
                        </a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-8">
    {{ $notifications->links() }}
</div>

<!-- Recipients Modal -->
<div id="recipientsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
    <div class="relative bg-white rounded-lg shadow-xl w-11/12 md:w-3/4 lg:w-1/2 max-h-96 overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 p-6 flex items-center justify-between">
            <h3 class="heading-tertiary" id="modalTitle">Recipients</h3>
            <button type="button" class="close-modal-btn text-gray-400 hover:text-gray-600 text-2xl">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-6">
            <div id="recipientsList" class="space-y-3">
                <div class="text-center py-8">
                    <div class="inline-block">
                        <i class="fas fa-spinner fa-spin text-2xl text-red-600"></i>
                    </div>
                    <p class="text-gray-600 mt-3">Loading recipients...</p>
                </div>
            </div>
        </div>
        <div class="sticky bottom-0 bg-gray-50 border-t border-gray-200 p-6 text-right">
            <button type="button" class="close-modal-btn btn-secondary">
                <i class="fas fa-times"></i>Close
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.view-recipients-btn').forEach(button => {
            button.addEventListener('click', function() {
                viewRecipients(this.getAttribute('data-notification-id'), this.getAttribute('data-notification-subject'));
            });
        });
        
        document.querySelectorAll('.close-modal-btn').forEach(button => {
            button.addEventListener('click', closeModal);
        });
    });

    function viewRecipients(notificationId, subject) {
        document.getElementById('modalTitle').textContent = 'Recipients: ' + subject;
        document.getElementById('recipientsModal').classList.remove('hidden');
        
        fetch(`/notifications/${notificationId}/recipients`)
            .then(response => response.json())
            .then(data => {
                const listDiv = document.getElementById('recipientsList');
                
                if (data.recipients && data.recipients.length > 0) {
                    let html = '';
                    data.recipients.forEach((recipient, index) => {
                        html += `
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg border border-gray-200 hover:border-red-300">
                                <div class="flex-shrink-0 w-10 h-10 bg-red-100 rounded-full flex items-center justify-center text-red-600 font-semibold">
                                    ${index + 1}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-semibold text-gray-900">${recipient.name}</div>
                                    <div class="text-sm text-gray-600">${recipient.email || 'No email'}</div>
                                    <div class="text-xs text-gray-500">${recipient.student_id ? 'ID: ' + recipient.student_id : ''}</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold ${
                                        recipient.status === 'active' ? 'badge-success' :
                                        recipient.status === 'graduated' ? 'badge-info' :
                                        'badge-warning'
                                    }">
                                        ${recipient.status || 'N/A'}
                                    </span>
                                </div>
                            </div>
                        `;
                    });
                    html += `<div class="mt-4 p-4 bg-red-50 rounded-lg border border-red-200">
                        <p class="font-semibold text-red-900"><i class="fas fa-info-circle mr-2"></i>Total Recipients: <strong>${data.recipients.length}</strong></p>
                    </div>`;
                    listDiv.innerHTML = html;
                } else {
                    listDiv.innerHTML = '<div class="text-center py-8 text-gray-500">No recipients found.</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('recipientsList').innerHTML = 
                    '<div class="text-center py-8 text-red-600"><i class="fas fa-exclamation-circle mr-2"></i>Error loading recipients</div>';
            });
    }

    function closeModal() {
        document.getElementById('recipientsModal').classList.add('hidden');
    }

    document.getElementById('recipientsModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    // Bulk selection logic
    function toggleSelectAllNotifications(checkbox) {
        document.querySelectorAll('.notification-checkbox').forEach(cb => cb.checked = checkbox.checked);
        updateNotificationSelection();
    }

    function updateNotificationSelection() {
        const selected = Array.from(document.querySelectorAll('.notification-checkbox:checked')).map(cb => cb.value);
        const count = selected.length;
        document.getElementById('selectedNotificationsCount').textContent = count;
        document.getElementById('bulkNotificationsActions').classList.toggle('hidden', count === 0);
    }

    function clearNotificationSelection() {
        document.querySelectorAll('.notification-checkbox').forEach(cb => cb.checked = false);
        document.getElementById('selectAllNotifications').checked = false;
        updateNotificationSelection();
    }

    function confirmBulkDelete() {
        const selected = Array.from(document.querySelectorAll('.notification-checkbox:checked')).map(cb => cb.value);
        if (selected.length === 0) {
            alert('Please select at least one notification to delete.');
            return;
        }

        if (!confirm(`Delete ${selected.length} notification(s)? This cannot be undone.`)) return;

        const form = document.getElementById('bulkNotificationsForm');
        document.getElementById('notificationIdsInput').value = selected.join(',');
        form.action = '{{ route("notifications.bulk-delete") }}';
        form.submit();
    }
</script>
@endsection
