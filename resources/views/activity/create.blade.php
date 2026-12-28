<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('Submit Activity') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-3xl mx-auto">
        @if (session('success'))
            <div class="bg-green-200 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-200 text-red-800 p-3 rounded mb-4">
                <ul class="list-disc px-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('activity.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow">
            @csrf

            <div class="grid grid-cols-1 gap-4">

                <div>
                    <label for="lecturer_id">Lecturer ID</label>
                    <input type="text" name="lecturer_id" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="lecturer_name">Lecturer Name</label>
                    <input type="text" name="lecturer_name" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="title">Title</label>
                    <input type="text" name="title" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="date">Date</label>
                    <input type="date" name="date" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="start_time">Start Time</label>
                    <input type="time" name="start_time" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="end_time">End Time</label>
                    <input type="time" name="end_time" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="location">Location</label>
                    <input type="text" name="location" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="participants">Participants</label>
                    <input type="text" name="participants" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="organized_by">Organized By</label>
                    <input type="text" name="organized_by" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label for="description">Description (optional)</label>
                    <textarea name="description" rows="3" class="w-full border rounded p-2"></textarea>
                </div>

                <div>
                    <label for="attachment">Attachment (Image/PDF)</label>
                    <input type="file" name="attachment" class="w-full">
                </div>

                <div class="mt-4">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Submit</button>
                </div>

            </div>
        </form>
    </div>
</x-app-layout>
