<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800 leading-tight">
            Activity Details
        </h2>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto">
        <div class="bg-white shadow-md rounded-lg px-6 py-8 sm:p-10 space-y-8">
            <br>
            <!-- Title -->
            <h3 class="text-3xl font-extrabold text-blue-700;">{{ $activity->title }}</h3>

            <!-- Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-4 text-sm text-gray-700">
                <div class="space-y-2">
                    <p><strong class="text-gray-900">Lecturer:</strong> {{ $activity->lecturer_name }} ({{ $activity->lecturer_id }})</p>
                    <p><strong class="text-gray-900">Date:</strong> {{ \Carbon\Carbon::parse($activity->date)->format('d M Y') }}</p>
                    <p><strong class="text-gray-900">Time:</strong> {{ $activity->start_time }} - {{ $activity->end_time }}</p>
                </div>
                <div class="space-y-2">
                    <p><strong class="text-gray-900">Location:</strong> {{ $activity->location }}</p>
                    <p><strong class="text-gray-900">Participants:</strong> {{ $activity->participants }}</p>
                    <p><strong class="text-gray-900">Organized By:</strong> {{ $activity->organized_by }}</p>
                </div>
            </div>

            <!-- Description -->
            <div>
                <h4 class="text-lg font-semibold text-gray-800 mb-2">Description</h4>
                <p class="text-gray-700 leading-relaxed">{{ $activity->description }}</p>
            </div>

            <!-- Attachment -->
            @if ($attachment)
                <div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-2">Attachment</h4>

                    @php
                        $ext = pathinfo($attachment->file_path, PATHINFO_EXTENSION);
                        $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                    @endphp

                    @if ($isImage)
                        <img src="{{ asset('storage/' . $attachment->file_path) }}"
                             alt="Attachment"
                             class="w-full max-w-xl rounded border mt-2 shadow-sm" />
                    @else
                        <a href="{{ asset('storage/' . $attachment->file_path) }}"
                           target="_blank"
                           class="text-blue-600 hover:underline">📄 View File</a>
                    @endif
                </div>
            @endif
            <br>
        </div>
    </div>
</x-app-layout>
