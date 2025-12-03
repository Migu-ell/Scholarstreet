@extends('layouts.admin')

@section('title', 'Import Preview - ScholarStreet')

@section('content')
    <div class="bg-[#d10000] text-white rounded-lg p-6 mb-6 shadow-sm">
        <h1 class="text-2xl font-semibold flex items-center gap-2">👁️ Import Preview</h1>
        <p class="text-red-100">Review the data before importing</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg p-6 shadow-sm border-l-4 border-[#009933]">
            <div class="text-2xl font-bold text-[#009933] mb-1">{{ $valid_count }}</div>
            <div class="text-sm text-gray-600">Valid Records to Import</div>
        </div>
        <div class="bg-white rounded-lg p-6 shadow-sm border-l-4 border-yellow-500">
            <div class="text-2xl font-bold text-yellow-600 mb-1">{{ $total }}</div>
            <div class="text-sm text-gray-600">Total Records Processed</div>
        </div>
        <div class="bg-white rounded-lg p-6 shadow-sm border-l-4 {{ $error_count > 0 ? 'border-red-500' : 'border-gray-300' }}">
            <div class="text-2xl font-bold {{ $error_count > 0 ? 'text-red-600' : 'text-gray-600' }} mb-1">{{ $error_count }}</div>
            <div class="text-sm text-gray-600">Records with Errors</div>
        </div>
    </div>

    <!-- Errors Section -->
    @if ($error_count > 0)
        <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-6">
            <h2 class="text-lg font-semibold text-red-800 mb-4">⚠️ Validation Errors</h2>
            <div class="space-y-4 max-h-64 overflow-y-auto">
                @foreach ($importErrors as $error)
                    <div class="bg-white p-4 rounded border border-red-200">
                        <p class="font-semibold text-red-700 mb-2">Row {{ $error['row'] }}:</p>
                        <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                            @foreach ($error['errors'] as $msg)
                                <li>{{ $msg }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Valid Records Preview -->
    @if ($valid_count > 0)
        <div class="bg-white rounded-lg p-6 shadow-sm mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">✓ Valid Records ({{ $valid_count }})</h2>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-2 text-left text-gray-700 font-semibold">#</th>
                            <th class="px-4 py-2 text-left text-gray-700 font-semibold">Student ID</th>
                            <th class="px-4 py-2 text-left text-gray-700 font-semibold">Name</th>
                            <th class="px-4 py-2 text-left text-gray-700 font-semibold">Email</th>
                            <th class="px-4 py-2 text-left text-gray-700 font-semibold">Course</th>
                            <th class="px-4 py-2 text-left text-gray-700 font-semibold">Scholarship Type</th>
                            <th class="px-4 py-2 text-right text-gray-700 font-semibold">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $index => $record)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-600">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $record['student_id'] }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $record['first_name'] }} {{ $record['last_name'] }}</td>
                                <td class="px-4 py-3 text-gray-600 text-xs">{{ $record['email'] }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $record['course'] }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $record['scholarship_type'] }}</td>
                                <td class="px-4 py-3 text-right font-medium text-[#009933]">₱{{ number_format($record['scholarship_amount'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($valid_count > 10)
                <p class="text-xs text-gray-500 mt-3 text-center">Showing 10 of {{ $valid_count }} records (scroll to see more)</p>
            @endif
        </div>

        <!-- Confirm Import Form -->
        <form action="{{ route('scholars.import.confirm') }}" method="POST" class="flex justify-between gap-3">
            @csrf
            <a href="{{ route('scholars.import') }}" class="inline-flex items-center gap-1 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium px-6 py-2 rounded-md">
                ⬅️ Back
            </a>
            <button type="submit" class="inline-flex items-center gap-1 bg-[#009933] hover:bg-[#007722] text-white text-sm font-medium px-6 py-2 rounded-md">
                ✓ Confirm & Import {{ $valid_count }} {{ $valid_count === 1 ? 'Scholar' : 'Scholars' }}
            </button>
        </form>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
            <p class="text-yellow-800">No valid records found to import. Please fix the validation errors above and try again.</p>
            <a href="{{ route('scholars.import') }}" class="inline-flex items-center gap-1 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium px-6 py-2 rounded-md mt-4">
                ⬅️ Back to Upload
            </a>
        </div>
    @endif
@endsection
