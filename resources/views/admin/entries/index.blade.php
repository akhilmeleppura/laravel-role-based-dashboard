<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin - All Entries</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('admin.entries.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Create New Entry</a>
                    
                    <table class="w-full border mt-4">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2">Name</th>
                                <th class="border p-2">Email</th>
                                <th class="border p-2">Amount</th>
                                <th class="border p-2">Assigned Staff</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($entries as $entry)
                            <tr>
                                <td class="border p-2">{{ $entry->name }}</td>
                                <td class="border p-2">{{ $entry->email }}</td>
                                <td class="border p-2">{{ $entry->amount }}</td>
                                <td class="border p-2">{{ $entry->staff->name ?? 'Unassigned' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>