@extends('layout')

@section('content')

<div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Add Task</h2>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block font-medium mb-1">Title</label>
            <input type="text" name="title"
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300">
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-1">Description</label>
            <textarea name="description"
                      class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"></textarea>
        </div>

        <div class="flex items-center mb-4">
            <input type="checkbox" name="is_completed" class="mr-2">
            <label>Completed</label>
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Save
        </button>
    </form>
</div>

@endsection
