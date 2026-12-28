<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('All Feedback Submitted') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-6xl mx-auto">
        <div class="bg-white p-6 rounded shadow">
            @if ($feedbacks->count())
                <table class="table-auto w-full">
                    <thead class="bg-gray-200 text-left">
                        <tr>
                            <th class="px-4 py-2">User</th>
                            <th class="px-4 py-2">Role</th>
                            <th class="px-4 py-2">Subject</th>
                            <th class="px-4 py-2">Message</th>
                            <th class="px-4 py-2">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($feedbacks as $feedback)
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $feedback->user->name }}</td>
                                <td class="px-4 py-2 capitalize">{{ $feedback->role }}</td>
                                <td class="px-4 py-2 font-semibold">{{ $feedback->subject }}</td>
                                <td class="px-4 py-2">{{ $feedback->message }}</td>
                                <td class="px-4 py-2 text-sm text-gray-600">{{ $feedback->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-600">No feedback submitted yet.</p>
            @endif
        </div>
    </div>
</x-app-layout>
