<!DOCTYPE html>
<html>
<head>
    <title>My Todos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 max-w-xl mx-auto mt-10">

    <h1 class="text-2xl font-bold mb-4">📝 Todo List</h1>

    {{-- Add Todo Form --}}
    <form method="POST" action="{{ route('todos.store') }}" class="flex gap-2 mb-6">
        @csrf
        <input name="title" placeholder="Add a new task..." 
               class="flex-1 border rounded px-3 py-2">
        <button class="bg-blue-500 text-white px-4 py-2 rounded">Add</button>
    </form>

    {{-- Validation Error --}}
    @error('title')
        <p class="text-red-500 mb-4">{{ $message }}</p>
    @enderror

    {{-- Todos List --}}
    @foreach($todos as $todo)
    <div class="flex items-center justify-between bg-white p-3 rounded shadow mb-2">
        
        {{-- Toggle Complete --}}
        <form method="POST" action="{{ route('todos.update', $todo) }}">
            @csrf @method('PATCH')
            <button class="{{ $todo->completed ? 'line-through text-gray-400' : '' }}">
                {{ $todo->title }}
            </button>
        </form>

        {{-- Delete --}}
        <form method="POST" action="{{ route('todos.destroy', $todo) }}">
            @csrf @method('DELETE')
            <button class="text-red-500">✕</button>
        </form>

    </div>
    @endforeach

</body>
</html>