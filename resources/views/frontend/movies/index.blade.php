<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <header class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Каталог фільмів</h1>
            <div>
                <a href="{{ LaravelLocalization::getLocalizedURL('uk') }}" class="mr-2">UA</a> |
                <a href="{{ LaravelLocalization::getLocalizedURL('en') }}" class="ml-2">EN</a>
            </div>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($movies as $movie)
                <a href="{{ route('movies.show', $movie->id) }}" class="block bg-white rounded shadow hover:shadow-lg">
                    <img src="{{ asset('storage/'.$movie->poster) }}" alt="{{ $movie->title_ua }}" class="rounded-t w-full h-64 object-cover">
                    <div class="p-4">
                        <h2 class="font-bold text-lg mb-2">
                            {{ App()->getLocale() === 'uk' ? $movie->title_ua : $movie->title_en }}
                        </h2>
                        <p class="text-gray-600 text-sm">{{ $movie->year }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $movies->links() }}
        </div>
    </div>
</x-app-layout>
