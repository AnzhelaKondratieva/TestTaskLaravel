<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Редагування фільму') }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto">
        <h3 class="text-lg font-bold mb-4">Редагувати фільм: {{ $movie->title_ua }}</h3>

        <form method="POST" action="{{ route('admin.movies.update', $movie) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div>
                <label>Статус:</label><br>
                <select name="status">
                    <option value="Show" {{ $movie->status == 'Show' ? 'selected' : '' }}>Показувати</option>
                    <option value="Hide" {{ $movie->status == 'Hide' ? 'selected' : '' }}>Приховати</option>
                </select>
            </div>
            <div>
                <label>Назва (укр):</label><br>
                <input type="text" name="title_ua" value="{{ old('title_ua', $movie->title_ua) }}" required>
            </div>
            <div>
                <label>Назва (англ):</label><br>
                <input type="text" name="title_en" value="{{ old('title_en', $movie->title_en) }}" required>
            </div>
            <div>
                <label>Опис (укр):</label><br>
                <textarea name="description_ua" rows="4">{{ old('description_ua', $movie->description_ua) }}</textarea>
            </div>
            <div>
                <label>Опис (англ):</label><br>
                <textarea name="description_en" rows="4">{{ old('description_en', $movie->description_en) }}</textarea>
            </div>
            <div>
                <label>Поточний постер:</label><br>
                @if ($movie->poster)
                    <img src="{{ asset('storage/' . $movie->poster) }}" alt="poster" width="150">
                @else
                    <p>— немає —</p>
                @endif
            </div>
            <div>
                <label>Змінити постер:</label><br>
                <input type="file" name="poster" accept="image/*">
            </div>
            <div>
                <label>Скріншоти:</label><br>
                @if (!empty($movie->screenshots))
                    @foreach ($movie->screenshots as $screenshot)
                        <img src="{{ asset('storage/' . $screenshot) }}" alt="screenshot" width="100">
                    @endforeach
                @else
                    <p>— немає —</p>
                @endif
                <br>
                <input type="file" name="screenshots[]" multiple accept="image/*">
            </div>
            <div>
                <label>ID відео трейлера (YouTube):</label><br>
                <input type="text" name="youtube_trailer_id" value="{{ old('youtube_trailer_id', $movie->youtube_trailer_id) }}">
            </div>
            <div>
                <label>Рік випуску:</label><br>
                <input type="number" name="release_year" value="{{ old('release_year', $movie->release_year) }}" min="1900" max="{{ date('Y') + 1 }}">
            </div>
            <div>
                <label>Теги:</label><br>
                <select name="tags[]" multiple>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}" {{ in_array($tag->id, $movie->tags->pluck('id')->toArray()) ? 'selected' : '' }}>
                            {{ $tag->name_ua }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Режисери:</label><br>
                <select name="directors[]" multiple>
                    @foreach ($directors as $director)
                        <option value="{{ $director->id }}" {{ $movie->persons->where('pivot.role', 'director')->pluck('id')->contains($director->id) ? 'selected' : '' }}>
                            {{ $director->name_ua }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Актори:</label><br>
                <select name="actors[]" multiple>
                    @foreach ($actors as $actor)
                        <option value="{{ $actor->id }}" {{ $movie->persons->where('pivot.role', 'actor')->pluck('id')->contains($actor->id) ? 'selected' : '' }}>
                            {{ $actor->name_ua }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Сценаристи:</label><br>
                <select name="writers[]" multiple>
                    @foreach ($writers as $writer)
                        <option value="{{ $writer->id }}" {{ $movie->persons->where('pivot.role', 'writer')->pluck('id')->contains($writer->id) ? 'selected' : '' }}>
                            {{ $writer->name_ua }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Композитори:</label><br>
                <select name="composers[]" multiple>
                    @foreach ($composers as $composer)
                        <option value="{{ $composer->id }}" {{ $movie->persons->where('pivot.role', 'composer')->pluck('id')->contains($composer->id) ? 'selected' : '' }}>
                            {{ $composer->name_ua }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Дата початку показу:</label><br>
                <input type="datetime-local" name="watch_start" value="{{ $movie->watch_start ? $movie->watch_start->format('Y-m-d\TH:i') : '' }}">
            </div>
            <div>
                <label>Дата кінця показу:</label><br>
                <input type="datetime-local" name="watch_end" value="{{ $movie->watch_end ? $movie->watch_end->format('Y-m-d\TH:i') : '' }}">
            </div>
            <div>
                <button type="submit">Оновити</button>
                <a href="{{ route('admin.movies.index') }}">Скасувати</a>
            </div>
        </form>
    </div>
</x-app-layout>
