    <div class="min-h-screen flex items-center justify-center px-6
                bg-gradient-to-b from-sky-200 to-sky-50">

        <div class="bg-white rounded-[26px] border border-black/10 shadow-lg
                    p-8 max-w-3xl w-full grid grid-cols-1 md:grid-cols-2 gap-10">

            <!-- LEFT -->
            <div class="text-blue-900 flex flex-col justify-center">
                <h1 class="text-3xl font-extrabold mb-2">Create Account!</h1>
                <p class="text-blue-700 mb-6">Let’s join the adventure!</p>
                <div class="text-[100px] text-center">🐣</div>
            </div>

            <!-- RIGHT -->
            <div>
                <h2 class="text-2xl font-extrabold mb-4">Sign Up</h2>

                <form wire:submit.prevent="register" class="space-y-5">

                    <div>
                        <label class="font-semibold text-blue-900">Full Name</label>
                        <input
                            type="text"
                            wire:model.defer="name"
                            class="w-full rounded-xl border border-black/10 p-3 mt-1"
                            placeholder="Your name"
                        >
                        @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="font-semibold text-blue-900">Email</label>
                        <input
                            type="email"
                            wire:model.defer="email"
                            class="w-full rounded-xl border border-black/10 p-3 mt-1"
                            placeholder="email@example.com"
                        >
                        @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="font-semibold text-blue-900">Password</label>
                        <input
                            type="password"
                            wire:model.defer="password"
                            class="w-full rounded-xl border border-black/10 p-3 mt-1"
                        >
                        @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 bg-pink-300 hover:bg-pink-400
                            rounded-full font-extrabold text-blue-900 shadow">
                        Create Account
                    </button>

                    <p class="text-sm text-center">
                        Already have an account?
                        <a href="{{ route('login') }}" class="font-semibold text-blue-700">
                            Login
                        </a>
                    </p>

                </form>
            </div>
        </div>
    </div>
