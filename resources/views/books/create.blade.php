<x-app-layout>
    <x-slot name="header">
        <h2 class="bg-blue-600 hover:bg-blue-700 text-white  font-bold text-bold py-1.5 px-2 rounded shadow transition cursor-pointer leading-tight">Add New Book</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <form action="{{ route('books.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700">Title</label>
                        <input type="text" name="title" class="w-full rounded border-gray-300" value="{{ old('title') }}" required>
                        @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Author</label>
                        <input type="text" name="author" class="w-full rounded border-gray-300" value="{{ old('author') }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">ISBN</label>
                        <input type="text" name="isbn" class="w-full rounded border-gray-300" value="{{ old('isbn') }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Total Copies</label>
                        <input type="number" name="total_copies" class="w-full rounded border-gray-300" value="{{ old('total_copies', 1) }}" required>
                    </div>
                    <button type="submit" class="bg-blue-600  hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg shadow transition cursor-pointer">Save Book</button>
                    <a href="{{ route('books.index')}}" class="bg-blue-600  hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg shadow transition cursor-pointer">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
