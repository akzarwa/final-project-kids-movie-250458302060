<div class="max-w-xl mx-auto bg-white rounded-2xl shadow p-6 space-y-6">

    <h2 class="text-xl font-bold text-blue-900">
        👤 My Profile
    </h2>

    <div>
        <label class="text-sm text-gray-600">Name</label>
        <input
            type="text"
            wire:model.defer="name"
            class="w-full px-4 py-2 border rounded-lg mt-1"
        >
        @error('name')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="text-sm text-gray-600">Email</label>
        <input
            type="email"
            wire:model.defer="email"
            class="w-full px-4 py-2 border rounded-lg mt-1"
        >
        @error('email')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex justify-end">
        <button
            wire:click="save"
            class="px-6 py-2 bg-yellow-300 rounded-full font-semibold hover:bg-yellow-400"
        >
            💾 Save Profile
        </button>
    </div>
</div>
