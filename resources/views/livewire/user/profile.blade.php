<div class="max-w-xl mx-auto bg-white rounded-2xl shadow p-6">
    <h2 class="text-2xl font-bold text-blue-900 mb-4">
        👤 My Profile
    </h2>

    <div class="space-y-2 text-sm">
        <div><strong>Name:</strong> {{ $user->name }}</div>
        <div><strong>Email:</strong> {{ $user->email }}</div>
    </div>

    <a
        href="{{ route('dashboard') }}"
        class="inline-block mt-4 px-4 py-2 bg-yellow-300 rounded-full font-semibold"
    >
        ← Back to Dashboard
    </a>
</div>
