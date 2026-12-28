<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
            {{ __('My Profile') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-xl mx-auto">
        <div class="bg-white dark:bg-gray-800 shadow rounded p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">Account Info</h3>

            <div class="mb-2">
                <strong>Name:</strong> {{ auth()->user()->name }}
            </div>
            <div class="mb-2">
                <strong>Email:</strong> {{ auth()->user()->email }}
            </div>
            <div class="mb-2">
                <strong>User ID:</strong> {{ auth()->user()->user_id }}
            </div>
            <div class="mb-2">
                <strong>Role:</strong> {{ ucfirst(auth()->user()->role) }}
            </div>
            <div class="mb-2">
                <strong>Joined At:</strong> {{ auth()->user()->created_at->format('Y-m-d H:i') }}
            </div>
        </div>
    </div>
</x-app-layout>







