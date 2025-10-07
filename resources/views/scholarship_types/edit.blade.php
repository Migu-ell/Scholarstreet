@extends('layouts.admin')

@section('title','Edit Scholarship Type')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold mb-1">✏️ Edit Scholarship Type</h1>
        <p class="text-sm text-gray-600">Update details or activation status.</p>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-sm">
        <form action="{{ route('scholarship-types.update', $scholarshipType) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-5">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $scholarshipType->name) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                @error('name')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-5">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="4" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Optional details (max 1000 chars)">{{ old('description', $scholarshipType->description) }}</textarea>
                @error('description')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="flex items-center mb-6">
                <input type="checkbox" id="active" name="active" value="1" class="h-4 w-4 text-blue-600 border-gray-300 rounded" {{ old('active', $scholarshipType->active) ? 'checked' : '' }}>
                <label for="active" class="ml-2 text-sm text-gray-700">Active (show in scholar forms)</label>
            </div>
            <div class="flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-6 py-2 rounded-md">💾 Update</button>
                <a href="{{ route('scholarship-types.index') }}" class="inline-flex items-center gap-1 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium px-5 py-2 rounded-md">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
