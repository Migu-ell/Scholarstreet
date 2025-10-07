@extends('layouts.admin')

@section('title','Scholarship Types')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-semibold">🎓 Scholarship Types</h1>
        <p class="text-sm text-gray-600 mt-1">Manage reusable scholarship classifications for scholars.</p>
    </div>
    <a href="{{ route('scholarship-types.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md">➕ New Type</a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4 text-sm">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4 text-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-4 rounded shadow-sm border border-gray-200">
        <div class="text-xs uppercase tracking-wide text-gray-500">Active</div>
        <div class="text-2xl font-bold text-green-600">{{ $activeCount }}</div>
    </div>
    <div class="bg-white p-4 rounded shadow-sm border border-gray-200">
        <div class="text-xs uppercase tracking-wide text-gray-500">Inactive</div>
        <div class="text-2xl font-bold text-amber-600">{{ $inactiveCount }}</div>
    </div>
    <div class="bg-white p-4 rounded shadow-sm border border-gray-200">
        <div class="text-xs uppercase tracking-wide text-gray-500">Total</div>
        <div class="text-2xl font-bold text-blue-600">{{ $types->count() }}</div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50">
            <tr class="text-left text-gray-600">
                <th class="px-4 py-3 font-medium">Name</th>
                <th class="px-4 py-3 font-medium w-1/2">Description</th>
                <th class="px-4 py-3 font-medium">Status</th>
                <th class="px-4 py-3 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($types as $type)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">{{ $type->name }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $type->description ? Str::limit($type->description, 90) : '—' }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold {{ $type->active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-700' }}">
                            {{ $type->active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <form action="{{ route('scholarship-types.toggle-active', $type) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-xs px-3 py-1 rounded-md font-medium {{ $type->active ? 'bg-amber-100 text-amber-700 hover:bg-amber-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                {{ $type->active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        <a href="{{ route('scholarship-types.edit', $type) }}" class="text-xs px-3 py-1 rounded-md font-medium bg-blue-100 text-blue-700 hover:bg-blue-200">Edit</a>
                        <form action="{{ route('scholarship-types.destroy', $type) }}" method="POST" class="inline" onsubmit="return confirm('Delete this scholarship type? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs px-3 py-1 rounded-md font-medium bg-red-100 text-red-700 hover:bg-red-200">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-10 text-center text-gray-500">No scholarship types yet. <a href="{{ route('scholarship-types.create') }}" class="text-blue-600 hover:underline">Create one</a>.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
