<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Upload Image</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <p><strong>Entry:</strong> {{ $entry->name }}</p>
                <p><strong>Current Image:</strong> {{ $entry->image_path ?? 'No Image' }}</p>
                
                <form action="{{ route('staff.entries.update', $entry->id) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <input type="file" name="image" class="border w-full p-2" required>
                    </div>
                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Upload</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout><x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Upload Image</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <p><strong>Entry:</strong> {{ $entry->name }}</p>
                <p><strong>Current Image:</strong> {{ $entry->image_path ?? 'No Image' }}</p>
                
                <form action="{{ route('staff.entries.update', $entry->id) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <input type="file" name="image" class="border w-full p-2" required>
                    </div>
                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Upload</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>