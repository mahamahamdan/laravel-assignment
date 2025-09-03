<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Activity') }}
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

                <form method="POST" action="{{ route('activities.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="title">Activity Title</label>
                        <input type="text" name="title" class="block w-full mt-1 border-gray-300 rounded-md" required>
                    </div>

                    <div class="mb-4">
                        <label for="remark">Remark (optional)</label>
                        <textarea name="remark" class="block w-full mt-1 border-gray-300 rounded-md"></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="status">Status</label>
                        <select name="status" class="block w-full mt-1 border-gray-300 rounded-md">
                            <option value="Pending">Pending</option>
                            <option value="Done">Done</option>
                        </select>
                    </div>

                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">
                        Save Activity
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
