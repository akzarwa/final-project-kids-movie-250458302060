    <div class="min-h-screen flex items-center justify-center bg-sky-100 relative overflow-hidden">

        <!-- DECORATIONS -->
        <div class="absolute top-8 left-8 text-5xl opacity-20">🐣</div>
        <div class="absolute bottom-12 right-10 text-5xl opacity-20">🐣</div>

        <!-- CARD -->
        <div
            class="bg-white rounded-2xl border border-black/10 shadow-xl
                p-8 w-full max-w-md relative z-10">

            <!-- TITLE -->
            <h1 class="text-3xl font-extrabold text-blue-900 mb-1">
                Hey Kiddo! 👋
            </h1>
            <p class="text-blue-700 mb-6">
                Yuk login dulu sebelum nonton!
            </p>

            <!-- ICON -->
            <div class="flex justify-center mb-5 text-6xl">
                🐣
            </div>

            <!-- FORM -->
            <form wire:submit.prevent="login" class="space-y-4">

                <!-- EMAIL -->
                <div>
                    <label class="block font-semibold text-blue-900 mb-1">
                        Email
                    </label>
                    <input
                        type="email"
                        wire:model.defer="email"
                        placeholder="Masukkan email"
                        class="w-full rounded-xl border border-black/10 px-4 py-3
                            outline-none focus:ring-2 focus:ring-yellow-300"
                    >
                    @error('email')
                        <p class="text-red-600 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- PASSWORD -->
                <div>
                    <label class="block font-semibold text-blue-900 mb-1">
                        Password
                    </label>
                    <input
                        type="password"
                        wire:model.defer="password"
                        placeholder="Masukkan password"
                        class="w-full rounded-xl border border-black/10 px-4 py-3
                            outline-none focus:ring-2 focus:ring-yellow-300"
                    >
                </div>

                <!-- BUTTON -->
                <button
                    type="submit"
                    class="w-full bg-yellow-300 hover:bg-yellow-400
                        transition py-3 rounded-full
                        font-extrabold text-blue-900 shadow-md">
                    Login
                </button>
            </form>

            <!-- FOOTER -->
            <div class="flex justify-between mt-4 text-sm">
                <a href="{{ route('register') }}"
                class="text-pink-700 font-semibold hover:text-pink-900">
                    Create Account
                </a>
            </div>

        </div>
    </div>
