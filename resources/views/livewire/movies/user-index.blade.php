<div class="min-h-screen">

    {{-- NAVBAR --}}
    <nav class="w-full flex items-center justify-between px-6 py-3 bg-white/60 rounded-xl max-w-7xl mx-auto mt-4">
        <h1 class="text-2xl font-bold text-blue-900">Watch!t Kids</h1>
    </nav>

    {{-- MOVIE GRID --}}
    <main class="max-w-7xl mx-auto px-6 mt-10">
        <div
            id="movieGrid"
            class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"
        ></div>
    </main>

    {{-- LIVEWIRE COMMENT POPUP --}}
    <livewire:movies.movie-comments />

    {{-- DATA DARI LIVEWIRE --}}
    <script>
        window.movieData = @json($movieData);
    </script>

    {{-- JS RENDER MOVIE --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const grid = document.getElementById('movieGrid');
            const movieData = window.movieData;

            function renderCards() {
                grid.innerHTML = '';

                movieData.forEach(m => {
                    const div = document.createElement('div');
                    div.className = 'border rounded-xl p-3 bg-white shadow';

                    div.innerHTML = `
                        <img src="${m.img}" class="rounded-lg h-56 w-full object-cover">
                        <h3 class="font-bold mt-2">${m.title}</h3>
                        <p class="text-sm">${m.year} • ${m.type}</p>

                        <button
    class="mt-2 px-3 py-1 bg-pink-200 rounded"
    onclick="Livewire.dispatch('openComments', { id: ${m.id}, title: '${m.title}' })"
>
    Comments 💬
</button>


                    `;

                    grid.appendChild(div);
                });
            }

            renderCards();
        });
    </script>

</div>
