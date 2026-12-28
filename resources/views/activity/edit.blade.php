<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('Edit Activity') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-3xl mx-auto">
        @if (session('success'))
            <div class="bg-green-200 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('activity.update', $activity->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow">
            @csrf
            @method('PUT')

            <div class="space-y-4">

                <div>
                    <label for="lecturer_id" class="block">Lecturer ID</label>
                    <input type="text" name="lecturer_id" value="{{ $activity->lecturer_id }}" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="lecturer_name" class="block">Lecturer Name</label>
                    <input type="text" name="lecturer_name" value="{{ $activity->lecturer_name }}" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="title" class="block">Title</label>
                    <input type="text" name="title" value="{{ $activity->title }}" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="date" class="block">Date</label>
                    <input type="date" name="date" value="{{ $activity->date }}" class="w-full border rounded p-2" required>
                </div>

                <div class="flex gap-4">
                    <div class="flex-1">
                        <label for="start_time" class="block">Start Time</label>
                        <input type="time" name="start_time" value="{{ $activity->start_time }}" class="w-full border rounded p-2" required>
                    </div>
                    <div class="flex-1">
                        <label for="end_time" class="block">End Time</label>
                        <input type="time" name="end_time" value="{{ $activity->end_time }}" class="w-full border rounded p-2" required>
                    </div>
                </div>

                <div>
                    <label for="location" class="block">Location</label>
                    <input type="text" name="location" value="{{ $activity->location }}" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="participants" class="block">Participants</label>
                    <input type="text" name="participants" value="{{ $activity->participants }}" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="organized_by" class="block">Organized By</label>
                    <input type="text" name="organized_by" value="{{ $activity->organized_by }}" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="description" class="block">Description</label>
                    <textarea name="description" rows="3" class="w-full border rounded p-2">{{ $activity->description }}</textarea>
                </div>

                <div>
                    <label for="attachment" class="block">Change Attachment (optional)</label>
                    <input type="file" name="attachment" class="w-full border rounded p-2">
                </div>

                <div class="pt-4">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>


