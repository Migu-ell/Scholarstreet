@extends('layouts.admin')

@section('title', 'Bulk Import Scholars - ScholarStreet')

@section('content')
    <div class="bg-[#d10000] text-white rounded-lg p-6 mb-6 shadow-sm">
        <h1 class="text-2xl font-semibold flex items-center gap-2">📊 Bulk Import Scholars</h1>
        <p class="text-red-100">Import multiple scholars from a CSV or Excel spreadsheet</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Instructions Card -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">📋 Instructions</h2>
                <div class="space-y-3 text-sm text-gray-700">
                    <p>
                        <strong>1. Download Template:</strong> Click the "Download Template" button to get a sample CSV file with all required columns.
                    </p>
                    <p>
                        <strong>2. Fill Your Data:</strong> Open the template in Excel or Google Sheets and add your scholar information. Make sure to fill in all required fields marked with an asterisk (*).
                    </p>
                    <p>
                        <strong>3. Required Columns:</strong>
                    </p>
                    <ul class="list-disc list-inside ml-2 space-y-1">
                        <li>Student ID *</li>
                        <li>First Name *</li>
                        <li>Last Name *</li>
                        <li>Email *</li>
                        <li>Contact Number *</li>
                        <li>Course *</li>
                        <li>Year Level * (1-5)</li>
                        <li>Scholarship Type *</li>
                        <li>Scholarship Amount * (numeric)</li>
                        <li>Start Date * (MM-DD-YYYY format)</li>
                    </ul>
                    <p class="mt-3">
                        <strong>4. Optional Columns:</strong> Middle Name, Address, Notes
                    </p>
                    <p>
                        <strong>5. Save & Upload:</strong> Save your file as CSV (.csv) and upload it here. The system will preview all records before importing.
                    </p>
                </div>
            </div>
        </div>

        <!-- Quick Links Card -->
        <div>
            <div class="bg-white rounded-lg p-6 shadow-sm">
                <h3 class="font-semibold text-gray-900 mb-4">Quick Links</h3>
                <div class="space-y-3">
                    <a href="{{ route('scholars.import.template') }}" class="block w-full bg-[#009933] hover:bg-[#007722] text-white text-center px-4 py-2 rounded-md text-sm font-medium">
                        📥 Download Template
                    </a>
                    <a href="{{ route('scholars.index') }}" class="block w-full bg-gray-600 hover:bg-gray-700 text-white text-center px-4 py-2 rounded-md text-sm font-medium">
                        📋 View All Scholars
                    </a>
                </div>

                <!-- File Format Info -->
                <div class="mt-6 p-4 bg-blue-50 rounded-md border border-blue-200">
                    <p class="text-xs font-semibold text-blue-900 mb-2">Supported Formats</p>
                    <ul class="text-xs text-blue-800 space-y-1">
                        <li>✓ CSV (.csv)</li>
                        <li>✓ Excel (.xlsx)</li>
                        <li>✓ Excel 97-2003 (.xls)</li>
                        <li>Max file size: 5 MB</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Form -->
    <div class="bg-white rounded-lg p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Upload File</h2>
        
        <form action="{{ route('scholars.import.preview') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center cursor-pointer hover:border-[#009933] hover:bg-green-50 transition" onclick="document.getElementById('fileInput').click()">
                <input type="file" id="fileInput" name="file" accept=".csv,.txt,.xls,.xlsx" class="hidden" required onchange="handleFileSelect()">
                
                <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                
                <p class="text-gray-700 font-medium mb-1">Drag and drop your file here</p>
                <p class="text-gray-500 text-sm mb-3">or click to browse</p>
                <p class="text-xs text-gray-400">Supported: CSV, XLS, XLSX (Max 5MB)</p>
            </div>

            <div id="fileInfo" class="hidden p-4 bg-green-50 border border-green-200 rounded-lg">
                <p class="text-sm text-green-800">
                    <strong>Selected file:</strong> <span id="fileName"></span>
                </p>
                <p class="text-xs text-green-700 mt-1">File size: <span id="fileSize"></span></p>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('scholars.index') }}" class="inline-flex items-center gap-1 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium px-6 py-2 rounded-md">
                    ❌ Cancel
                </a>
                <button type="submit" id="submitBtn" disabled class="inline-flex items-center gap-1 bg-[#009933] hover:bg-[#007722] disabled:bg-gray-400 disabled:cursor-not-allowed text-white text-sm font-medium px-6 py-2 rounded-md">
                    📤 Preview Import
                </button>
            </div>
        </form>
    </div>

    <script>
        function handleFileSelect() {
            const input = document.getElementById('fileInput');
            const fileInfo = document.getElementById('fileInfo');
            const fileName = document.getElementById('fileName');
            const fileSize = document.getElementById('fileSize');
            const submitBtn = document.getElementById('submitBtn');

            if (input.files.length > 0) {
                const file = input.files[0];
                fileName.textContent = file.name;
                fileSize.textContent = (file.size / 1024).toFixed(2) + ' KB';
                fileInfo.classList.remove('hidden');
                submitBtn.disabled = false;
            } else {
                fileInfo.classList.add('hidden');
                submitBtn.disabled = true;
            }
        }

        // Handle drag and drop
        const dropZone = document.querySelector('[ondrop]');
        const dragZone = document.querySelector('.border-dashed');

        if (dragZone) {
            dragZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dragZone.classList.add('border-[#009933]', 'bg-green-50');
            });

            dragZone.addEventListener('dragleave', () => {
                dragZone.classList.remove('border-[#009933]', 'bg-green-50');
            });

            dragZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dragZone.classList.remove('border-[#009933]', 'bg-green-50');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    document.getElementById('fileInput').files = files;
                    handleFileSelect();
                }
            });
        }
    </script>
@endsection
