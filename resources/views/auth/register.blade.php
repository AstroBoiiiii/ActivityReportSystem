<x-guest-layout>

    <!-- 💥 LARGE TITLE with FORCED SPACE BELOW -->
    <div class="w-full text-center">
        <h1 class="text-5xl font-extrabold text-gray-800 tracking-widest font-sans uppercase mb-16">
            College Activity Report
        </h1>
    </div>

    <!-- 👇 Hardcoded fallback space -->
    <div class="mb-16"><br></div>

    <!-- 🔴 Validation Errors -->
    @if ($errors->any())
        <div class="mb-4">
            <div class="font-medium text-red-600">Whoops! Something went wrong.</div>
            <ul class="mt-3 list-disc list-inside text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 📝 Registration Form -->
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block font-medium text-sm text-gray-700">Full Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                class="block mt-1 w-full rounded border-gray-300 shadow-sm" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                class="block mt-1 w-full rounded border-gray-300 shadow-sm" />
        </div>

        <!-- User ID -->
        <div class="mt-4">
            <label for="user_id" class="block font-medium text-sm text-gray-700">User ID (e.g. L001 or S001)</label>
            <input id="user_id" type="text" name="user_id" value="{{ old('user_id') }}" required
                class="block mt-1 w-full rounded border-gray-300 shadow-sm" />
        </div>

        <!-- Role -->
        <div class="mt-4">
            <label for="role" class="block font-medium text-sm text-gray-700">Role</label>
            <select id="role" name="role" required class="block mt-1 w-full rounded border-gray-300 shadow-sm">
                <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select role</option>
                <option value="lecturer" {{ old('role') === 'lecturer' ? 'selected' : '' }}>Lecturer</option>
                <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Student</option>
            </select>
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label for="password" class="block font-medium text-sm text-gray-700">Password</label>
            <input id="password" type="password" name="password" required
                class="block mt-1 w-full rounded border-gray-300 shadow-sm" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <label for="password_confirmation" class="block font-medium text-sm text-gray-700">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                class="block mt-1 w-full rounded border-gray-300 shadow-sm" />
        </div>

        <!-- Submit -->
        <div class="mt-6">
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow">
                Register
            </button>
        </div>
    </form>

    <!-- Already Registered -->
    <div class="mt-4 text-center">
        <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
            Already registered?
        </a>
    </div>
</x-guest-layout>
