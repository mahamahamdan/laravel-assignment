<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Activity Report') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">

                <!-- Filter Form -->
                <form method="GET" action="{{ route('activities.report') }}" class="mb-6 flex gap-4">
                    <div>
                        <label for="start_date" class="block font-medium text-sm text-gray-700">Start Date</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label for="end_date" class="block font-medium text-sm text-gray-700">End Date</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="border-gray-300 rounded-md">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
                    </div>
                </form>

                <!-- Activities Table -->
                @if($activities->isNotEmpty())
                    <div class="mt-6">
                        <h3 class="text-lg font-semibold mb-2">Activities</h3>
                        <table class="table-auto w-full border">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 border">Title</th>
                                    <th class="px-4 py-2 border">Remark</th>
                                    <th class="px-4 py-2 border">Status</th>
                                    <th class="px-4 py-2 border">Updated By</th>
                                    <th class="px-4 py-2 border">Updated At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activities as $activity)
                                    <tr>
                                        <td class="px-4 py-2 border">{{ $activity->title }}</td>
                                        <td class="px-4 py-2 border">{{ $activity->remark }}</td>
                                        <td class="px-4 py-2 border">
                                            @if($activity->status === 'Done')
                                                <span class="text-green-600 font-semibold">✅ Done</span>
                                            @elseif($activity->status === 'Pending')
                                                <span class="text-yellow-600 font-semibold">⏳ Pending</span>
                                            @else
                                                <span class="text-gray-600">{{ $activity->status }}</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 border">{{ optional($activity->updater)->name }}</td>
                                        <td class="px-4 py-2 border">{{ $activity->updated_at->format('Y-m-d H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="mt-4 text-gray-500">No activities found for this period.</p>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
