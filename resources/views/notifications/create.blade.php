@extends('layouts.admin')

@section('title','Compose Notification')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Flash Messages -->
    @if(session('success'))
    <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
        <span class="block sm:inline">{{ session('error') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="mb-8">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800 mb-1">📨 Compose Notification</h1>
                <p class="text-gray-600 text-sm">Send announcements to scholars via Email and/or SMS.</p>
            </div>
            <a href="{{ route('notifications.index') }}" class="inline-flex items-center gap-1 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium px-4 py-2 rounded-md">📋 View All</a>
        </div>
    </div>

    <!-- Quick Announcement Card -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4 text-blue-600">📢 Quick Announcement</h2>
        
        <form action="{{ route('notifications.quick-announcement') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                    <input type="text" name="subject" id="subject" maxlength="120" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                           placeholder="e.g., Scholarship Payment Ready" required>
                    <div id="subject-counter" class="mt-1 text-xs text-gray-500">0 / 120</div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Send To</label>
                    <select name="recipients" id="recipientType" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all_active">All Active Scholars</option>
                        <option value="all_graduated">All Graduated Scholars</option>
                        <option value="all_inactive">All Inactive/Suspended Scholars</option>
                        <option value="all_scholars">All Scholars (Any Status)</option>
                        <option value="by_scholarship">Filter by Scholarship Type</option>
                        <option value="specific">Select Specific Individuals</option>
                    </select>
                </div>
            </div>
            
            <!-- Filter by Scholarship Type (shown when "Filter by Scholarship Type" is chosen) -->
            <div id="scholarshipTypeFilter" class="hidden mt-4 p-4 bg-blue-50 border border-blue-300 rounded-md">
                <label class="block text-sm font-medium text-blue-800 mb-3">📚 Select Scholarship Type(s)</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @php
                        $scholarshipTypes = ['Academic Excellence', 'Athletic Scholarship', 'Need-Based Scholarship', 'Merit Scholarship', 'STEM Scholarship', 'Arts Scholarship', 'Community Service Scholarship', 'Other'];
                    @endphp
                    @foreach($scholarshipTypes as $type)
                        <label class="flex items-center gap-2 p-3 bg-white hover:bg-blue-100 rounded border border-blue-200 cursor-pointer">
                            <input type="checkbox" name="scholarship_types[]" value="{{ $type }}" class="scholarship-type-checkbox h-4 w-4 text-blue-600 border-gray-300 rounded">
                            <div class="text-sm font-medium text-gray-800">{{ $type }}</div>
                        </label>
                    @endforeach
                </div>
                <div class="mt-3 text-xs text-blue-700">
                    <strong>Note:</strong> Select one or more scholarship types to send to those scholars only.
                </div>
            </div>
            
            <!-- Individual Scholar Selection (shown when "Select Specific Individuals" is chosen) -->
            <div id="scholarSelector" class="hidden mt-4 p-4 bg-green-50 border border-green-300 rounded-md">
                <div class="mb-3">
                    <label class="block text-sm font-medium text-green-800 mb-2">👥 Individual Scholar Selection</label>
                    <input type="text" id="scholarSearch" placeholder="Search by name, student ID, or email..." class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                
                <!-- Filter Options -->
                <div class="mb-3 grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Filter by Status</label>
                        <select id="individualStatusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                            <option value="">All Statuses</option>
                            <option value="active">Active</option>
                            <option value="graduated">Graduated</option>
                            <option value="inactive">Inactive/Suspended</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Filter by Scholarship Type</label>
                        <select id="individualTypeFilter" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                            <option value="">All Types</option>
                            @php
                                $scholarshipTypes = ['Academic Excellence', 'Athletic Scholarship', 'Need-Based Scholarship', 'Merit Scholarship', 'STEM Scholarship', 'Arts Scholarship', 'Community Service Scholarship', 'Other'];
                            @endphp
                            @foreach($scholarshipTypes as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="max-h-80 overflow-y-auto space-y-1 bg-white rounded border border-green-200 p-2" id="scholarList">
                    @foreach(\App\Models\Scholar::orderBy('first_name')->get() as $scholar)
                        <label class="flex items-center gap-2 p-2 hover:bg-green-100 rounded cursor-pointer scholar-item" 
                               data-status="{{ $scholar->status }}" 
                               data-type="{{ $scholar->scholarship_type }}"
                               data-search="{{ strtolower($scholar->first_name . ' ' . $scholar->last_name . ' ' . $scholar->student_id . ' ' . $scholar->email) }}">
                            <input type="checkbox" name="scholar_ids[]" value="{{ $scholar->id }}" class="scholar-checkbox h-4 w-4 text-green-600 border-gray-300 rounded">
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-800">{{ $scholar->first_name }} {{ $scholar->last_name }}</div>
                                <div class="text-xs text-gray-600">
                                    {{ $scholar->student_id }} • {{ $scholar->scholarship_type ?? 'No Type' }} • 
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                        @if($scholar->status === 'active') bg-green-100 text-green-700
                                        @elseif($scholar->status === 'graduated') bg-blue-100 text-blue-700
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ ucfirst($scholar->status) }}
                                    </span>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
                
                <div class="mt-3 flex flex-wrap gap-2 items-center justify-between">
                    <div class="flex gap-2">
                        <button type="button" onclick="selectAllScholars()" class="text-xs px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">Select All Visible</button>
                        <button type="button" onclick="deselectAllScholars()" class="text-xs px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">Deselect All</button>
                    </div>
                    <div class="text-xs text-green-700">
                        <strong>Selected:</strong> <span id="selectedCount">0</span> scholar(s)
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                <textarea name="message" id="message" rows="6" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                          placeholder="Dear scholars, your scholarship payment is ready for pickup. Please visit the office from 9 AM to 5 PM with your valid ID." required></textarea>
                <div class="flex flex-wrap items-center gap-4 mt-2 text-xs">
                    <span id="message-counter" class="text-gray-500">0 chars</span>
                    <span id="sms-counter" class="text-gray-500">SMS Segments: 0 / 5 (limit ~800 chars)</span>
                    <span id="email-estimate" class="text-gray-500 hidden">Est. reading time: <span id="reading-time">0s</span></span>
                </div>
            </div>

            <div id="live-preview" class="hidden mt-6 border border-dashed border-gray-300 rounded-lg p-4 bg-gray-50">
                <div class="flex items-center justify-between mb-2 text-xs text-gray-500">
                    <span>Live Preview</span>
                    <button type="button" id="toggle-preview" class="text-blue-600 hover:underline">Hide</button>
                </div>
                <h4 class="font-semibold mb-2" id="preview-subject">(Subject)</h4>
                <pre id="preview-message" class="whitespace-pre-wrap text-sm leading-relaxed"></pre>
            </div>
            <button type="button" id="show-preview" class="mt-4 text-xs text-blue-600 hover:underline">Show Live Preview</button>
            
            <div class="mt-6 flex gap-4">
                <button type="submit" name="type" value="email" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                    📧 Send Email to All
                </button>
                <button type="button" onclick="sendSMSToAll()" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 transition duration-200">
                    📱 Send SMS to All
                </button>
                <button type="button" onclick="checkSMSBalance()" class="bg-gray-600 text-white px-6 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                    💳 Check SMS Balance
                </button>
            </div>
        </form>
    </div>

    <!-- Common Message Templates -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4 text-green-600">📝 Message Templates</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <h3 class="font-semibold text-gray-800 mb-2">💰 Payment Ready</h3>
                <p class="text-sm text-gray-600 mb-3">For scholars whose payments are ready for pickup</p>
                <button onclick="useTemplate('payment')" class="text-blue-600 text-sm hover:underline">Use Template</button>
            </div>
            
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <h3 class="font-semibold text-gray-800 mb-2">⏰ Deadline Reminder</h3>
                <p class="text-sm text-gray-600 mb-3">Remind scholars about important deadlines</p>
                <button onclick="useTemplate('deadline')" class="text-blue-600 text-sm hover:underline">Use Template</button>
            </div>
            
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <h3 class="font-semibold text-gray-800 mb-2">📄 Document Required</h3>
                <p class="text-sm text-gray-600 mb-3">Request specific documents from scholars</p>
                <button onclick="useTemplate('document')" class="text-blue-600 text-sm hover:underline">Use Template</button>
            </div>
            
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <h3 class="font-semibold text-gray-800 mb-2">🎓 Status Update</h3>
                <p class="text-sm text-gray-600 mb-3">Update scholars about their application status</p>
                <button onclick="useTemplate('status')" class="text-blue-600 text-sm hover:underline">Use Template</button>
            </div>
            
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <h3 class="font-semibold text-gray-800 mb-2">🏫 Office Visit</h3>
                <p class="text-sm text-gray-600 mb-3">Request scholars to visit the office</p>
                <button onclick="useTemplate('visit')" class="text-blue-600 text-sm hover:underline">Use Template</button>
            </div>
            
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <h3 class="font-semibold text-gray-800 mb-2">🎉 Congratulations</h3>
                <p class="text-sm text-gray-600 mb-3">Congratulate scholars on achievements</p>
                <button onclick="useTemplate('congrats')" class="text-blue-600 text-sm hover:underline">Use Template</button>
            </div>
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <h3 class="font-semibold text-gray-800 mb-2">📱 SMS Templates</h3>
                <p class="text-sm text-gray-600 mb-3">Short versions optimized for SMS (160 characters)</p>
                <button onclick="useTemplate('sms_payment')" class="text-green-600 text-sm hover:underline mr-2">Payment</button>
                <button onclick="useTemplate('sms_visit')" class="text-green-600 text-sm hover:underline mr-2">Visit</button>
                <button onclick="useTemplate('sms_deadline')" class="text-green-600 text-sm hover:underline">Deadline</button>
            </div>
            
        </div>
    </div>

    <!-- Recent list removed to streamline compose experience; use index page instead -->
</div>

<script>
// Message templates
const templates = {
    payment: {
        subject: "Scholarship Payment Ready for Pickup",
        message: "Dear Scholar,\n\nYour scholarship payment is now ready for pickup at our office.\n\nPlease visit us during office hours (9 AM - 5 PM, Monday to Friday) with a valid ID.\n\nThank you!"
    },
    deadline: {
        subject: "Important Deadline Reminder",
        message: "Dear Scholar,\n\nThis is a reminder that the deadline for submitting your required documents is approaching.\n\nPlease ensure all documents are submitted before the deadline to avoid any issues with your scholarship.\n\nThank you!"
    },
    document: {
        subject: "Additional Documents Required",
        message: "Dear Scholar,\n\nWe need additional documents to process your scholarship application.\n\nPlease bring the required documents to our office at your earliest convenience.\n\nThank you!"
    },
    status: {
        subject: "Scholarship Application Status Update",
        message: "Dear Scholar,\n\nWe have an update regarding your scholarship application status.\n\nPlease visit our office or contact us for more details.\n\nThank you!"
    },
    visit: {
        subject: "Office Visit Required",
        message: "Dear Scholar,\n\nYou are required to visit our office for an important matter regarding your scholarship.\n\nPlease visit us during office hours with a valid ID.\n\nThank you!"
    },
    congrats: {
        subject: "Congratulations on Your Achievement!",
        message: "Dear Scholar,\n\nCongratulations on your recent achievement! We are proud of your accomplishments.\n\nKeep up the excellent work!\n\nBest regards!"
    },
    // SMS Templates (shorter versions)
    sms_payment: {
        subject: "Payment Ready",
        message: "Your scholarship payment is ready! Visit our office 9AM-5PM, Mon-Fri with valid ID. - Scholar Street"
    },
    sms_visit: {
        subject: "Office Visit Required", 
        message: "Please visit our office for an important scholarship matter. Bring valid ID. Office hours: 9AM-5PM, Mon-Fri. - Scholar Street"
    },
    sms_deadline: {
        subject: "Deadline Reminder",
        message: "Reminder: Document submission deadline approaching. Submit requirements ASAP to avoid issues. - Scholar Street"
    }
};

function useTemplate(type) {
    const template = templates[type];
    const subj = document.querySelector('input[name="subject"]');
    const msg = document.querySelector('textarea[name="message"]');
    subj.value = template.subject;
    msg.value = template.message;
    updateMetrics();
}

function sendSMSToAll() {
    const subject = document.querySelector('input[name="subject"]').value;
    const message = document.querySelector('textarea[name="message"]').value;
    const recipients = document.querySelector('select[name="recipients"]').value;
    
    if (!subject || !message) {
        alert('Please fill in both subject and message before sending SMS.');
        return;
    }
    
    // Validate specific recipient selections
    if (recipients === 'by_scholarship') {
        const scholarshipCheckboxes = document.querySelectorAll('input[name="scholarship_types[]"]:checked');
        if (scholarshipCheckboxes.length === 0) {
            alert('Please select at least one scholarship type.');
            return;
        }
    }
    
    if (recipients === 'specific') {
        const scholarCheckboxes = document.querySelectorAll('input[name="scholar_ids[]"]:checked');
        if (scholarCheckboxes.length === 0) {
            alert('Please select at least one scholar from the list.');
            return;
        }
    }
    
    // Check message length for SMS
    const smsContent = subject + '\n\n' + message + '\n\n- Scholar Street';
    if (smsContent.length > 800) {
        alert('Message too long for SMS (max 800 characters). Current: ' + smsContent.length + ' characters. Please use shorter message or SMS templates.');
        return;
    }
    
    // Confirm before sending
    if (!confirm('Send SMS to selected recipients? This will use your SMS gateway.')) {
        return;
    }
    
    // Create a form and submit for SMS
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("notifications.quick-sms") }}';
    
    // Add CSRF token
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = '{{ csrf_token() }}';
    form.appendChild(csrfInput);
    
    // Add subject
    const subjectInput = document.createElement('input');
    subjectInput.type = 'hidden';
    subjectInput.name = 'subject';
    subjectInput.value = subject;
    form.appendChild(subjectInput);
    
    // Add message
    const messageInput = document.createElement('input');
    messageInput.type = 'hidden';
    messageInput.name = 'message';
    messageInput.value = message;
    form.appendChild(messageInput);
    
    // Add recipients selection
    const recipientsInput = document.createElement('input');
    recipientsInput.type = 'hidden';
    recipientsInput.name = 'recipients';
    recipientsInput.value = recipients;
    form.appendChild(recipientsInput);
    
    // Add scholarship types if applicable
    if (recipients === 'by_scholarship') {
        const scholarshipCheckboxes = document.querySelectorAll('input[name="scholarship_types[]"]:checked');
        scholarshipCheckboxes.forEach(checkbox => {
            const typeInput = document.createElement('input');
            typeInput.type = 'hidden';
            typeInput.name = 'scholarship_types[]';
            typeInput.value = checkbox.value;
            form.appendChild(typeInput);
        });
        
        const statusFilterEl = document.querySelector('select[name="scholarship_status_filter"]');
        const statusFilter = statusFilterEl ? statusFilterEl.value : 'active';
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'scholarship_status_filter';
        statusInput.value = statusFilter;
        form.appendChild(statusInput);
    }
    
    // Add individual scholar IDs if applicable
    if (recipients === 'specific') {
        const scholarCheckboxes = document.querySelectorAll('input[name="scholar_ids[]"]:checked');
        scholarCheckboxes.forEach(checkbox => {
            const scholarInput = document.createElement('input');
            scholarInput.type = 'hidden';
            scholarInput.name = 'scholar_ids[]';
            scholarInput.value = checkbox.value;
            form.appendChild(scholarInput);
        });
    }
    
    document.body.appendChild(form);
    form.submit();
}

function checkSMSBalance() {
    fetch('{{ route("notifications.sms-balance") }}')
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('Error checking balance: ' + data.error);
            } else {
                // Show provider-specific information
                let balanceMessage = '📱 SMS Provider: ' + (data.provider || 'Unknown').toUpperCase() + '\n\n';
                balanceMessage += data.message || 'Balance information not available';
                
                if (data.balance) {
                    balanceMessage += '\n\nBalance: ' + data.balance;
                }
                
                alert(balanceMessage);
            }
        })
        .catch(error => {
            alert('Error checking SMS balance: ' + error.message);
        });
}

// Live metrics & preview logic
const subjectInput = document.getElementById('subject');
const messageInput = document.getElementById('message');
const subjectCounter = document.getElementById('subject-counter');
const messageCounter = document.getElementById('message-counter');
const smsCounter = document.getElementById('sms-counter');
const previewWrapper = document.getElementById('live-preview');
const previewSubject = document.getElementById('preview-subject');
const previewMessage = document.getElementById('preview-message');
const showPreviewBtn = document.getElementById('show-preview');
const togglePreviewBtn = document.getElementById('toggle-preview');
const readingTimeSpan = document.getElementById('reading-time');
const emailEstimate = document.getElementById('email-estimate');

function calcReadingTime(text) {
    const words = text.trim().split(/\s+/).filter(Boolean).length;
    const seconds = Math.max(5, Math.round(words / 3)); // ~180 wpm baseline
    return seconds + 's';
}

function updateMetrics() {
    const subj = subjectInput.value;
    const msg = messageInput.value;
    subjectCounter.textContent = `${subj.length} / 120`;
    const smsContent = subj + '\n\n' + msg + '\n\n- Scholar Street';
    const chars = smsContent.length;
    messageCounter.textContent = `${msg.length} chars`;
    const segmentSize = 160; // rough for GSM basic; concatenated segments reduce per-segment but keep simple
    const segments = chars === 0 ? 0 : Math.ceil(chars / segmentSize);
    smsCounter.textContent = `SMS Segments: ${segments} / 5 (limit ~800 chars)`;
    smsCounter.className = `text-xs ${chars > 800 ? 'text-red-600' : 'text-gray-500'}`;
    // Preview update
    previewSubject.textContent = subj || '(Subject)';
    previewMessage.textContent = msg || '';
    readingTimeSpan.textContent = calcReadingTime(msg);
    emailEstimate.classList.toggle('hidden', msg.length === 0);
}

subjectInput.addEventListener('input', updateMetrics);
messageInput.addEventListener('input', updateMetrics);

showPreviewBtn.addEventListener('click', () => {
    previewWrapper.classList.remove('hidden');
    showPreviewBtn.classList.add('hidden');
    updateMetrics();
});

togglePreviewBtn.addEventListener('click', () => {
    previewWrapper.classList.add('hidden');
    showPreviewBtn.classList.remove('hidden');
});

// Initialize metrics
updateMetrics();

// Advanced Scholar Selection System
const recipientType = document.getElementById('recipientType');
const scholarSelector = document.getElementById('scholarSelector');
const scholarshipTypeFilter = document.getElementById('scholarshipTypeFilter');
const scholarSearch = document.getElementById('scholarSearch');
const individualStatusFilter = document.getElementById('individualStatusFilter');
const individualTypeFilter = document.getElementById('individualTypeFilter');

// Toggle selection panels based on recipient type
recipientType.addEventListener('change', function() {
    // Hide all panels first
    scholarSelector.classList.add('hidden');
    scholarshipTypeFilter.classList.add('hidden');
    
    // Show appropriate panel
    if (this.value === 'specific') {
        scholarSelector.classList.remove('hidden');
        updateSelectedCount();
    } else if (this.value === 'by_scholarship') {
        scholarshipTypeFilter.classList.remove('hidden');
    }
});

// Individual scholar search and filter
if (scholarSearch) {
    scholarSearch.addEventListener('input', filterScholars);
}
if (individualStatusFilter) {
    individualStatusFilter.addEventListener('change', filterScholars);
}
if (individualTypeFilter) {
    individualTypeFilter.addEventListener('change', filterScholars);
}

function filterScholars() {
    const searchTerm = scholarSearch ? scholarSearch.value.toLowerCase() : '';
    const statusFilter = individualStatusFilter ? individualStatusFilter.value : '';
    const typeFilter = individualTypeFilter ? individualTypeFilter.value : '';
    
    const scholarItems = document.querySelectorAll('.scholar-item');
    let visibleCount = 0;
    
    scholarItems.forEach(item => {
        const searchText = item.dataset.search || '';
        const status = item.dataset.status || '';
        const type = item.dataset.type || '';
        
        // Check all filter conditions
        const matchesSearch = searchTerm === '' || searchText.includes(searchTerm);
        const matchesStatus = statusFilter === '' || status === statusFilter;
        const matchesType = typeFilter === '' || type === typeFilter;
        
        if (matchesSearch && matchesStatus && matchesType) {
            item.style.display = '';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });
    
    updateSelectedCount();
}

// Select/Deselect scholars
function selectAllScholars() {
    document.querySelectorAll('.scholar-item').forEach(item => {
        if (item.style.display !== 'none') {
            const checkbox = item.querySelector('.scholar-checkbox');
            if (checkbox) checkbox.checked = true;
        }
    });
    updateSelectedCount();
}

function deselectAllScholars() {
    document.querySelectorAll('.scholar-checkbox').forEach(cb => cb.checked = false);
    updateSelectedCount();
}

// Update selected count
function updateSelectedCount() {
    const selectedCount = document.querySelectorAll('.scholar-checkbox:checked').length;
    const countElement = document.getElementById('selectedCount');
    if (countElement) {
        countElement.textContent = selectedCount;
    }
}

// Add event listeners to all checkboxes
document.querySelectorAll('.scholar-checkbox').forEach(cb => {
    cb.addEventListener('change', updateSelectedCount);
});

// Scholarship type filter count preview
document.querySelectorAll('.scholarship-type-checkbox').forEach(cb => {
    cb.addEventListener('change', updateScholarshipTypeCount);
});

const scholarshipStatusFilterEl = document.getElementById('scholarshipStatusFilter');
if (scholarshipStatusFilterEl) {
    scholarshipStatusFilterEl.addEventListener('change', updateScholarshipTypeCount);
}

function updateScholarshipTypeCount() {
    const countElement = document.getElementById('scholarshipTypeCount');
    if (!countElement) return; // Element doesn't exist, skip update
    
    const selectedTypes = Array.from(document.querySelectorAll('.scholarship-type-checkbox:checked')).map(cb => cb.value);
    const statusFilter = scholarshipStatusFilterEl ? scholarshipStatusFilterEl.value : 'active';
    
    if (selectedTypes.length === 0) {
        countElement.textContent = 'Select scholarship types to see count';
        return;
    }
    
    // In a real implementation, you'd fetch this via AJAX
    // For now, show a placeholder message
    const typeNames = Array.from(document.querySelectorAll('.scholarship-type-checkbox:checked'))
        .map(cb => cb.closest('label').textContent.trim().split('\n')[0]);
    
    countElement.textContent = `Selected: ${typeNames.join(', ')} (${statusFilter} status)`;
}
</script>
@endsection