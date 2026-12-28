<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('Submit Feedback') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-3xl mx-auto">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('feedback.store') }}" class="bg-white p-6 rounded shadow">
            @csrf

            <div class="mb-4">
                <label for="subject" class="block font-medium text-sm text-gray-700">Subject</label>
                <input type="text" name="subject" id="subject" class="w-full mt-1 p-2 border rounded" required>
            </div>

            <div class="mb-4">
                <label for="message" class="block font-medium text-sm text-gray-700">Message</label>
                <textarea name="message" id="message" rows="4" class="w-full mt-1 p-2 border rounded" required></textarea>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Submit Feedback
            </button>
        </form>
    </div>
</x-app-layout>
