<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Book: {{ $book->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <form action="{{ route('books.update', $book) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-gray-700">Title</label>
                        <input type="text" name="title" class="w-full rounded border-gray-300" value="{{ old('title', $book->title) }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Author</label>
                        <input type="text" name="author" class="w-full rounded border-gray-300" value="{{ old('author', $book->author) }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">ISBN</label>
                        <input type="text" name="isbn" class="w-full rounded border-gray-300" value="{{ old('isbn', $book->isbn) }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Copies</label>
                        <input type="number" name="total_copies" class="w-full rounded border-gray-300" value="{{ old('total_copies', $book->total_copies) }}" required>
                    </div>

                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm py-1.5 px-3 rounded shadow transition cursor-pointer">Update Book</button>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
