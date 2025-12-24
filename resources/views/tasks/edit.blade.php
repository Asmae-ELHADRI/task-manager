@extends('layout')

@section('content')

<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">
        Edit Task
    </h2>

    <form method="POST" action="{{ route('tasks.update', $task->id) }}">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Title
            </label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $task->title) }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2
                          focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Description
            </label>
            <textarea name="description"
                      rows="4"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2
                             focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $task->description) }}</textarea>
        </div>

        <!-- Completed -->
        <div class="flex items-center mb-6">
            <input type="checkbox"
                   name="is_completed"
                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                   {{ old('is_completed', $task->is_completed) ? 'checked' : '' }}>
            <label class="ml-2 text-sm text-gray-700">
                Mark as completed
            </label>
        </div>

        <!-- Actions -->
        <div class="flex justify-between">
            <a href="{{ route('tasks.index') }}"
               class="text-gray-600 hover:text-gray-800">
                ← Back
            </a>

            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg
                           hover:bg-blue-700 transition">
                Update Task
            </button>
        </div>
    </form>
</div>

@endsection
