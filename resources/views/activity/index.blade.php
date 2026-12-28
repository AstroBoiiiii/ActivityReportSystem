<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800 leading-tight">
            All Submitted Activities
        </h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto px-4">
        <!-- 🔍 Search + Filter Form -->
        <div class="mb-6 bg-white p-6 rounded shadow">
            <form method="GET" action="{{ route('activity.index') }}" class="grid grid-cols-1 sm:grid-cols-3 md:grid-cols-4 gap-4">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search title or lecturer..."
                    class="border-gray-300 rounded w-full shadow-sm p-2" />

                <input type="date" name="date" value="{{ request('date') }}"
                    class="border-gray-300 rounded w-full shadow-sm p-2" />

                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition w-full sm:col-span-1">
                    Filter
                </button>

                <a href="{{ route('activity.index') }}"
                    class="text-gray-500 text-sm underline sm:col-span-1 mt-2 sm:mt-0">
                    Reset Filters
                </a>
            </form>
        </div>

        <!-- 📄 Activities Grid -->
        @if ($activities->count())
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 py-8">
                @foreach ($activities as $activity)
                    <div class="bg-white rounded-xl shadow hover:shadow-lg transition duration-200 overflow-hidden">

                        <!-- Link to details -->
                        <a href="{{ route('activity.show', $activity->id) }}" class="block">
                            @php
                                $attachment = \DB::table('attachments')->where('activity_id', $activity->id)->first();
                                $extension = $attachment ? pathinfo($attachment->file_path, PATHINFO_EXTENSION) : null;
                                $isImage = $attachment && in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            @endphp

                            <!-- 📷 Image or Placeholder -->
                            @if ($isImage)
                                <img src="{{ asset('storage/' . $attachment->file_path) }}"
                                    alt="Activity Image"
                                    class="w-full h-48 object-cover" />
                            @else
                                <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400 text-sm">
                                    No Image
                                </div>
                            @endif

                            <!-- 📑 Activity Content -->
                            <div class="p-5 space-y-2">
                                <h3 class="text-xl font-semibold text-gray-800">{{ $activity->title }}</h3>
                                <p class="text-sm text-gray-500">
                                    {{ $activity->lecturer_name }} • {{ \Carbon\Carbon::parse($activity->date)->format('d M Y') }}
                                </p>
                                <p class="text-sm text-gray-600">📍 {{ $activity->location }}</p>
                            </div>
                        </a>

                        <!-- ⚙️ Action Area -->
                        @php
                            $user = auth()->user();
                            $isOwner = $user && $user->id === $activity->created_by_user_id;
                            $isAdmin = $user && $user->role === 'admin';
                        @endphp

                        @if($isOwner || $isAdmin || ($attachment && !$isImage))
                            <div class="px-5 pb-4 pt-2 flex flex-wrap justify-between items-center text-sm">
                                <div class="flex gap-4">
                                    @if($isOwner || $isAdmin)
                                        <a href="{{ route('activity.edit', $activity->id) }}" class="text-blue-600 hover:underline font-medium">
                                            ✏️ Edit
                                        </a>

                                        <form action="{{ route('activity.destroy', $activity->id) }}" method="POST"
                                            onsubmit="return confirm('Delete this activity?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline font-medium">
                                                🗑️ Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                @if ($attachment && !$isImage)
                                    <a href="{{ asset('storage/' . $attachment->file_path) }}"
                                    class="text-blue-500 hover:underline"
                                    target="_blank">
                                        📄 View File
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </section>
        @else
            <div class="text-center text-gray-500 mt-10">
                No activities submitted yet.
            </div>
        @endif


    </div>
</x-app-layout>
