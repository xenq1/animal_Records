@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <div class="max-w-md mx-auto">
        <h1 class="text-3xl font-bold mb-6">{{ $animal->name }}</h1>

        <div class="bg-white rounded shadow-md p-6 mb-6">
            <div class="mb-4">
                <h2 class="text-gray-500 text-sm font-semibold uppercase">Species</h2>
                <p class="text-lg">{{ $animal->species }}</p>
            </div>

            <div class="mb-4">
                <h2 class="text-gray-500 text-sm font-semibold uppercase">Age</h2>
                <p class="text-lg">{{ $animal->age }} years old</p>
            </div>

            <div class="mb-6">
                <h2 class="text-gray-500 text-sm font-semibold uppercase">Habitat</h2>
                <p class="text-lg">{{ $animal->habitat }}</p>
            </div>

            <div class="flex gap-4">
                <a href="{{ route('animals.edit', $animal) }}" class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded text-center">
                    Edit
                </a>
                <form action="{{ route('animals.destroy', $animal) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        <a href="{{ route('animals.index') }}" class="text-blue-500 hover:text-blue-600">← Back to List</a>
    </div>
</div>
@endsection
