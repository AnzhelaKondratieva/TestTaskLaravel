<x-app-layout>
    <div class="max-w-4xl mx-auto p-6">
        <header class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">{{ $movie->title_ua }}</h1>
            <div>
                <a href="{{ LaravelLocalization::getLocalizedURL('uk') }}" class="mr-2">UA</a> |
                <a href="{{ LaravelLocalization::getLocalizedURL('en') }}" class="ml-2">EN</a>
            </div>
        </header>
        <a href="{{ route('home') }}" class="text-blue-600 hover:underline">Назад</a>

        <div class="mt-6 bg-white rounded shadow p-6">
            <h1 class="text-3xl font-bold mb-2">
                {{ App()->getLocale() === 'uk' ? $movie->title_ua : $movie->title_en }}
            </h1>
            <p class="text-gray-600 mb-4">Дата виходу: {{ $movie->release_year }}</p>

            <img src="{{ asset('storage/'.$movie->poster) }}" alt="" class="w-full rounded mb-6">

            <p class="mb-6">
                {{ App()->getLocale() === 'uk' ? $movie->description_ua : $movie->description_en }}
            </p>

            @if($showTrailer && $movie->youtube_trailer_id)
                <div class="aspect-w-16 aspect-h-9 mb-6">
                    <iframe
                        width="100%" height="400"
                        src="https://www.youtube.com/embed/{{ $movie->youtube_trailer_id }}"
                        frameborder="0" allowfullscreen>
                    </iframe>
                </div>
            @endif

            <div>
                <h3 class="font-semibold mb-2">Режисер:</h3>
                @foreach($movie->persons->where('pivot.role', 'director') as $director)
                    <span class="inline-block bg-gray-200 text-gray-700 px-2 py-1 rounded text-sm mr-2">
                        {{ App()->getLocale() === 'uk' ? $director->name_ua : $director->name_en }}
                    </span>
                @endforeach
            </div>

            <div>
                <h3 class="font-semibold mb-2">Сценарист:</h3>
                @foreach($movie->persons->where('pivot.role', 'writer') as $writer)
                    <span class="inline-block bg-gray-200 text-gray-700 px-2 py-1 rounded text-sm mr-2">
                        {{ App()->getLocale() === 'uk' ? $writer->name_ua : $writer->name_en }}
                    </span>
                @endforeach
            </div>

            <div>
                <h3 class="font-semibold mb-2">Актор:</h3>
                @foreach($movie->persons->where('pivot.role', 'actor') as $actor)
                    <span class="inline-block bg-gray-200 text-gray-700 px-2 py-1 rounded text-sm mr-2">
                        {{ App()->getLocale() === 'uk' ? $actor->name_ua : $actor->name_en }}
                    </span>
                @endforeach
            </div>

            <div>
                <h3 class="font-semibold mb-2">Композитор:</h3>
                @foreach($movie->persons->where('pivot.role', 'composer') as $composer)
                    <span class="inline-block bg-gray-200 text-gray-700 px-2 py-1 rounded text-sm mr-2">
                        {{ App()->getLocale() === 'uk' ? $composer->name_ua : $composer->name_en }}
                    </span>
                @endforeach
            </div>

            <div>
                <h3 class="font-semibold mb-2">Теги:</h3>
                @foreach($movie->tags as $tag)
                    <span class="inline-block bg-gray-200 text-gray-700 px-2 py-1 rounded text-sm mr-2">
                        {{ App()->getLocale() === 'uk' ? $tag->name_ua : $tag->name_en }}
                    </span>
                @endforeach
            </div>

            @if($movie->screenshots && count($movie->screenshots))
                <h2 class="text-xl font-semibold mt-6 mb-2">Скріншоти</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($movie->screenshots as $shot)
                        <img src="{{ asset('storage/' . $shot) }}" alt="Скріншот">
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
