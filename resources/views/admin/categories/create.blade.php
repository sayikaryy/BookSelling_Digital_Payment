@extends('layouts.admin')

@section('title', 'Create Category')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Add New Category</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Create a new classification category for bookstore inventory.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
            &larr; Back to Categories
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Category Name *</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g. Artificial Intelligence & Data Science"
                    class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white @error('name') border-rose-500 @enderror">
                @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="description" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Description</label>
                <textarea name="description" id="description" rows="3" placeholder="Brief summary of books categorized under this topic..."
                    class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">{{ old('description') }}</textarea>
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                    class="w-5 h-5 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                <label for="is_active" class="text-sm font-semibold text-slate-800">Category Active</label>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold shadow-lg shadow-blue-600/30 transition-all">
                    Create Category
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
