<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Borrow a Book</h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Title</th>
                            <th class="py-2">Author</th>
                            <th class="py-2">Copies Available</th>
                            <th class="py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-3">{{ $book->title }}</td>
                                <td class="py-3">{{ $book->author }}</td>
                                <td class="py-3">{{ $book->total_copies }}</td>
                                <td class="py-3 flex items-center gap-2">
                                    @if($book->total_copies > 0)
                                    <!--Borrow Button Form -->
                                        <form action="{{ route('book.borrow.submit', $book) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-black font-bold text-sm py-1.5 px-3 rounded shadow transition cursor-pointer">Borrow</button>
                                        </form>
                                    @else
                                        <span class="text-gray-500 font-medium text-sm px-3 py-1.5 bg-gray-100 rounded">Unavailable</span>
                                    @endif

                                    <!--Return Button Form -->
                                    <form action="{{ route('book.return.submit') }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-black font-bold text-sm py-1.5 px-3 rounded shadow transition cursor-pointer">Return</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-gray-500">No books found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
