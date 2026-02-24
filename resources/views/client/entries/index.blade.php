<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Client - View Entries</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2">Name</th>
                                <th class="border p-2">Email</th>
                                <th class="border p-2">Amount</th>
                                <th class="border p-2">Image</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($entries as $entry)
                            <tr>
                                <td class="border p-2">{{ $entry->name }}</td>
                                <td class="border p-2">{{ $entry->email }}</td>
                                <td class="border p-2">${{ $entry->amount }}</td>
                                <td class="border p-2">
                                    @if($entry->image_path)
                                        <img src="{{ asset('storage/' . $entry->image_path) }}" class="h-16 w-16 object-cover">
                                    @else
                                        No Image
                                    @endif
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