@extends('layouts.admin')
@section('title','Notifications')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-semibold">📨 Notifications</h1>
        <p class="text-sm text-gray-600">Browse, manage, and prune recent notifications.</p>
    </div>
    <a href="{{ route('notifications.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md">➕ Compose</a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4 text-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4 text-sm">{{ session('error') }}</div>
@endif

<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50">
        <tr class="text-left text-gray-600">
            <th class="px-4 py-3 font-medium">Subject</th>
            <th class="px-4 py-3 font-medium">Type</th>
            <th class="px-4 py-3 font-medium">Recipients</th>
            <th class="px-4 py-3 font-medium">Status</th>
            <th class="px-4 py-3 font-medium">Sent</th>
            <th class="px-4 py-3 font-medium text-right">Actions</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @forelse($notifications as $notification)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">
                    <div class="font-medium">{{ Str::limit($notification->subject, 50) }}</div>
                    <div class="text-gray-500 text-xs">{{ Str::limit($notification->message, 90) }}</div>
                </td>
                <td class="px-4 py-3 capitalize">{{ $notification->type }}</td>
                <td class="px-4 py-3">{{ is_array($notification->recipients) ? count($notification->recipients) : 0 }}</td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold
                        @if($notification->status==='sent') bg-green-100 text-green-700
                        @elseif($notification->status==='failed') bg-red-100 text-red-700
                        @else bg-yellow-100 text-yellow-700 @endif">
                        {{ ucfirst($notification->status) }}
                    </span>
                </td>
                <td class="px-4 py-3 text-xs text-gray-500">{{ $notification->sent_at ? $notification->sent_at->format('M d, Y H:i') : '—' }}</td>
                <td class="px-4 py-3 text-right space-x-2">
                    <button type="button"
                            data-notification-id="{{ $notification->id }}" 
                            data-notification-subject="{{ $notification->subject }}"
                            class="view-recipients-btn text-xs px-3 py-1 rounded-md font-medium bg-blue-100 text-blue-700 hover:bg-blue-200">
                        👥 View Recipients
                    </button>
                    <form action="{{ route('notifications.destroy', $notification) }}" method="POST" class="inline" onsubmit="return confirm('Delete this notification?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs px-3 py-1 rounded-md font-medium bg-red-100 text-red-700 hover:bg-red-200">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-4 py-10 text-center text-gray-500">No notifications yet.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $notifications->links() }}</div>

<!-- Recipients Modal -->
<div id="recipientsModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900" id="modalTitle">Recipients</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="mt-2">
            <div id="recipientsList" class="max-h-96 overflow-y-auto">
                <div class="text-center py-8 text-gray-500">
                    <svg class="animate-spin h-8 w-8 mx-auto mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Loading recipients...
                </div>
            </div>
        </div>
        <div class="mt-4 flex justify-end">
            <button onclick="closeModal()" class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700">
                Close
            </button>
        </div>
    </div>
</div>

<script>
// Add event listeners to all "View Recipients" buttons
document.addEventListener('DOMContentLoaded', function() {
    const viewButtons = document.querySelectorAll('.view-recipients-btn');
    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const notificationId = this.getAttribute('data-notification-id');
            const subject = this.getAttribute('data-notification-subject');
            viewRecipients(notificationId, subject);
        });
    });
});

function viewRecipients(notificationId, subject) {
    document.getElementById('modalTitle').textContent = 'Recipients: ' + subject;
    document.getElementById('recipientsModal').classList.remove('hidden');
    
    // Fetch recipients
    fetch(`/notifications/${notificationId}/recipients`)
        .then(response => response.json())
        .then(data => {
            const listDiv = document.getElementById('recipientsList');
            
            if (data.recipients && data.recipients.length > 0) {
                let html = '<div class="space-y-2">';
                data.recipients.forEach((recipient, index) => {
                    html += `
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-semibold text-sm">
                                ${index + 1}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-900">${recipient.name}</div>
                                <div class="text-xs text-gray-500">
                                    ${recipient.email || 'No email'} • ${recipient.phone || 'No phone'}
                                </div>
                                ${recipient.student_id ? `<div class="text-xs text-gray-400">ID: ${recipient.student_id}</div>` : ''}
                            </div>
                            <div class="flex-shrink-0">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold ${
                                    recipient.status === 'active' ? 'bg-green-100 text-green-700' :
                                    recipient.status === 'graduated' ? 'bg-blue-100 text-blue-700' :
                                    'bg-gray-100 text-gray-700'
                                }">
                                    ${recipient.status || 'N/A'}
                                </span>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                html += `<div class="mt-4 p-3 bg-blue-50 rounded-lg text-sm text-blue-800">
                    <strong>Total Recipients:</strong> ${data.recipients.length}
                </div>`;
                listDiv.innerHTML = html;
            } else {
                listDiv.innerHTML = '<div class="text-center py-8 text-gray-500">No recipients found.</div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('recipientsList').innerHTML = 
                '<div class="text-center py-8 text-red-500">Error loading recipients. Please try again.</div>';
        });
}

function closeModal() {
    document.getElementById('recipientsModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('recipientsModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>
@endsection
