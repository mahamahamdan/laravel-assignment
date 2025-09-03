<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Activity') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('activities.update', $activity->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="title" class="block font-medium text-sm text-gray-700">Activity Title</label>
                        <input type="text" name="title" value="{{ $activity->title }}" class="block w-full mt-1 border-gray-300 rounded-md" disabled>
                        <small class="text-gray-500">Title cannot be edited.</small>
                    </div>

                    <div class="mb-4">
                        <label for="remark" class="block font-medium text-sm text-gray-700">Remark</label>
                        <textarea name="remark" class="block w-full mt-1 border-gray-300 rounded-md">{{ $activity->remark }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="block font-medium text-sm text-gray-700">Status</label>
                        <select name="status" class="block w-full mt-1 border-gray-300 rounded-md">
                            <option value="Pending" {{ $activity->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Done" {{ $activity->status === 'Done' ? 'selected' : '' }}>Done</option>
                        </select>
                    </div>

                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                        Update Activity
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
