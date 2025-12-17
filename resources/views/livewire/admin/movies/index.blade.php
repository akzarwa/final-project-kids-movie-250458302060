<div class="min-h-screen p-6">

    {{-- CONTENT --}}
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT PANEL --}}
        <div class="cartoon p-4 bg-white shadow-md rounded-2xl">
            <h3 class="text-lg font-bold text-blue-900 mb-3">
                ⚡ Quick Actions
            </h3>

            <div class="space-y-3">
                <button
                    wire:click="openCreateModal"
                    class="w-full px-3 py-2 bg-yellow-300 rounded-full font-bold text-blue-900 hover:bg-yellow-400">
                    + Add Movie
                </button>

                <button
                    wire:click="refreshData"
                    wire:loading.attr="disabled"
                    class="w-full px-3 py-2 bg-white rounded-full font-semibold text-blue-900
                           hover:bg-yellow-100 disabled:opacity-60">
                    🔄 Refresh Data
                </button>
            </div>
        </div>

        {{-- CENTER PANEL --}}
        <div class="lg:col-span-2">
            @include('livewire.admin.movies.table', ['movies' => $movies])
        </div>
    </section>

    {{-- CHART --}}
    <livewire:admin.movies.genre-chart class="mt-6" />

    {{-- CREATE MODAL --}}
    @if ($showCreateModal)
        <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
            <div class="bg-white w-full max-w-md rounded-xl p-5 relative cartoon">
                <button
                    wire:click="closeCreateModal"
                    class="absolute top-3 right-3 text-lg font-bold">
                    ✕
                </button>

                <livewire:admin.movies.create />
            </div>
        </div>
    @endif

    {{-- EDIT MODAL --}}
    @if ($showEditModal && $editingMovieId)
        <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
            <div class="bg-white w-full max-w-md rounded-xl p-5 relative cartoon">
                <button
                    wire:click="closeEditModal"
                    class="absolute top-3 right-3 text-lg font-bold">
                    ✕
                </button>

                <livewire:admin.movies.edit
                    :movieId="$editingMovieId"
                    wire:key="'edit-'.$editingMovieId" />
            </div>
        </div>
    @endif

    {{-- DELETE MODAL --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl w-full max-w-sm p-6 text-center cartoon">
                <h2 class="text-lg font-bold mb-2">🗑 Delete Movie</h2>

                <p class="text-gray-600 mb-6">
                    Are you sure you want to delete this movie?
                    <br>
                    <span class="text-red-500 font-semibold">
                        This action cannot be undone.
                    </span>
                </p>

                <div class="flex justify-center gap-3">
                    <button
                        wire:click="cancelDelete"
                        class="px-4 py-2 rounded-full bg-gray-200 font-semibold">
                        Cancel
                    </button>

                    <button
                        wire:click="delete"
                        class="px-4 py-2 rounded-full bg-red-600 text-white font-bold">
                        Yes, Delete
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
