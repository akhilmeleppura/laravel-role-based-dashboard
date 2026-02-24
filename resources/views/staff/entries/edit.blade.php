<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Upload Image for {{ $entry->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($entry->image_path)
                        <div class="mb-4">
                            <p class="font-bold">Current Image:</p>
                            <img src="{{ asset('storage/' . $entry->image_path) }}" class="h-40 w-auto border">
                        </div>
                    @endif

                    <form action="{{ route('staff.entries.update', $entry->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Select Image</label>
                            <input type="file" name="image" class="border w-full p-2" required>
                        </div>
                        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Upload</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>