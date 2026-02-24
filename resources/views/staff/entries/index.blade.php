<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Staff - My Assigned Entries</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2">Name</th>
                                <th class="border p-2">Image Status</th>
                                <th class="border p-2">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($entries as $entry)
                            <tr>
                                <td class="border p-2">{{ $entry->name }}</td>
                                <td class="border p-2">
                                    @if($entry->image_path)
                                        <span class="text-green-600">Uploaded</span>
                                    @else
                                        <span class="text-red-600">Pending</span>
                                    @endif
                                </td>
                                <td class="border p-2">
                                    <a href="{{ route('staff.entries.edit', $entry->id) }}" class="bg-blue-500 text-white px-2 py-1 rounded text-sm">Upload Image</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>