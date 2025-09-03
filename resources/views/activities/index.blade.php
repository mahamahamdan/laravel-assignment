<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Activities') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($activities->isEmpty())
                <div class="bg-white p-6 rounded shadow">
                    <p>No activities found.</p>
                </div>
            @else
                <div class="bg-white p-6 rounded shadow">
                    <table class="table-auto w-full">
                        <thead>
                            <tr>
                                <th class="text-left px-4 py-2">Title</th>
                                <th class="text-left px-4 py-2">Remark</th>
                                <th class="text-left px-4 py-2">Status</th>
                                <th class="text-left px-4 py-2">Created At</th>
                                <th class="text-left px-4 py-2">Updated By / Time</th>
                                <th class="text-left px-4 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activities as $activity)
                                <tr class="border-t">
                                    <td class="px-4 py-2">{{ $activity->title }}</td>
                                    <td class="px-4 py-2">{{ $activity->remark }}</td>

                                    <!-- Status update form -->
                                    <td class="px-4 py-2">
                                        <form method="POST" action="{{ route('activities.updateStatus', $activity->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" class="border-gray-300 rounded">
                                                <option value="Pending" {{ $activity->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Done" {{ $activity->status === 'Done' ? 'selected' : '' }}>Done</option>
                                            </select>
                                        </form>
                                    </td>

                                    <!-- Created At -->
                                    <td class="px-4 py-2">{{ $activity->created_at->format('Y-m-d H:i:s') }}</td>

                                    <!-- Updated By / Time -->
                                    <td class="px-4 py-2">
                                        {{ $activity->updater ? $activity->updater->name : 'N/A' }}<br>
                                        <small>
                                            {{ $activity->updated_at ? $activity->updated_at->format('Y-m-d H:i:s') : 'N/A' }}
                                            ({{ $activity->updated_at ? $activity->updated_at->diffForHumans() : '' }})
                                        </small>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-4 py-2 whitespace-nowrap">
                                        <a href="{{ route('activities.edit', $activity->id) }}" 
                                           class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                                           Edit
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
