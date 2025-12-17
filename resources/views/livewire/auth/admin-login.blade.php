<div class="bg-slate-800 text-white p-8 rounded-xl w-full max-w-md shadow-xl">

    <h1 class="text-2xl font-extrabold mb-2">Admin Login</h1>
    <p class="text-sm text-slate-300 mb-6">Restricted access</p>

    <form wire:submit.prevent="login" class="space-y-4">

        <input
            type="email"
            wire:model.defer="email"
            placeholder="Admin Email"
            class="w-full p-3 rounded bg-slate-700 outline-none"
        >

        <input
            type="password"
            wire:model.defer="password"
            placeholder="Password"
            class="w-full p-3 rounded bg-slate-700 outline-none"
        >

        @error('email')
            <p class="text-red-400 text-sm">{{ $message }}</p>
        @enderror

        <button class="w-full py-3 bg-indigo-600 rounded font-bold">
            Login
        </button>
    </form>
</div>
