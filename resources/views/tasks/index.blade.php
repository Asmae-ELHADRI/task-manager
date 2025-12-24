@extends('layout')

@section('content')

<div class="flex justify-end mb-4">
    <a href="{{ route('tasks.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
        + Add Task
    </a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3">Title</th>
                <th class="p-3">Status</th>
                <th class="p-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($tasks as $task)
            <tr class="border-b">
                <td class="p-3">{{ $task->title }}</td>
                <td class="p-3">
                    @if($task->is_completed)
                        <span class="text-green-600 font-semibold">Completed</span>
                    @else
                        <span class="text-yellow-600 font-semibold">Pending</span>
                    @endif
                </td>
                <td class="p-3 text-right space-x-2">
                    <a href="{{ route('tasks.edit', $task->id) }}"
                       class="text-blue-600 hover:underline">
                        Edit
                    </a>

                    <form action="{{ route('tasks.destroy', $task->id) }}"
                          method="POST"
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline"
                                onclick="return confirm('Delete this task?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="p-6 text-center text-gray-500">
                    No tasks found.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
