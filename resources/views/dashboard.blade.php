<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-extrabold text-gray-800 leading-tight">
            Welcome, {{ Auth::user()->name }}
        </h2>
    </x-slot>

    <div class="py-10 px-4 max-w-7xl mx-auto">
        <!-- 🧩 Updated spacing + font here -->
        <h3 class="text-3xl font-extrabold text-gray-800 mb-8 mt-8 tracking-wide">
            Recent Activities
        </h3>

        @php
            $activities = \App\Models\Activity::latest()->take(6)->get();
        @endphp

        @if ($activities->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach ($activities as $activity)
                    <div class="bg-white shadow-sm rounded-md overflow-hidden hover:shadow-md transition text-sm">
                        @php
                            $attachment = \DB::table('attachments')->where('activity_id', $activity->id)->first();
                            $isImage = $attachment && in_array(strtolower(pathinfo($attachment->file_path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp']);
                        @endphp

                        @if ($isImage)
                            <img src="{{ asset('storage/' . $attachment->file_path) }}" class="w-full h-24 object-cover" alt="Activity Image">
                        @else
                            <div class="w-full h-40 bg-gray-200 flex items-center justify-center text-gray-500">
                                No Image
                            </div>
                        @endif

                        <div class="p-3 space-y-1">
                            <h4 class="text-lg font-bold text-gray-800">{{ $activity->title }}</h4>
                            <p class="text-sm text-gray-500">{{ $activity->lecturer_name }} - {{ \Carbon\Carbon::parse($activity->date)->format('d M Y') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-gray-500">No activities submitted yet.</div>
        @endif
    </div>
</x-app-layout>
