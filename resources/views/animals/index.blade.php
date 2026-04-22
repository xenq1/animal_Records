@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Animal Records</h1>
        <a href="{{ route('animals.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
            Add Animal
        </a>
    </div>

    @if ($animals->isEmpty())
        <p class="text-gray-500">No animals found.</p>
    @else
        <div class="overflow-x-auto overflow-hidden">
            <table class="w-full border-collapse border border-gray-300 rounded-lg">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-center">ID</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Name</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Species</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Age</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Habitat</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($animals as $animal)
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $animal->id }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $animal->name }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $animal->species }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $animal->age }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $animal->habitat }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <a href="{{ route('animals.show', $animal) }}" class="text-blue-500 hover:text-blue-600 mr-2">View</a>
                                <a href="{{ route('animals.edit', $animal) }}" class="text-yellow-500 hover:text-yellow-600 mr-2">Edit</a>
                                <form action="{{ route('animals.destroy', $animal) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</div>
@endsection
