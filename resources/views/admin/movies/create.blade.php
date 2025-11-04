<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Створення фільму') }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto">
        <h3 class="text-lg font-bold mb-4">Додати фільм</h3>

        <form method="POST" action="{{ route('admin.movies.store') }}" enctype="multipart/form-data">
            @csrf

            <div>
                <label>Статус:</label><br>
                <select name="status">
                    <option value="Show">Показувати</option>
                    <option value="Hide">Приховати</option>
                </select>
            </div>
            <div>
                <label>Назва (укр):</label><br>
                <input type="text" name="title_ua" required>
            </div>
            <div>
                <label>Назва (англ):</label><br>
                <input type="text" name="title_en" required>
            </div>
            <div>
                <label>Опис (укр):</label><br>
                <textarea name="description_ua" rows="4"></textarea>
            </div>
            <div>
                <label>Опис (англ):</label><br>
                <textarea name="description_en" rows="4"></textarea>
            </div>
            <div>
                <label>Постер:</label><br>
                <input type="file" name="poster" accept="image/*">
            </div>
            <div>
                <label>Скріншоти:</label><br>
                <input type="file" name="screenshots[]" multiple accept="image/*">
            </div>
            <div>
                <label>ID відео трейлера (YouTube):</label><br>
                <input type="text" name="youtube_trailer_id" placeholder="Наприклад: dQw4w9WgXcQ">
            </div>
            <div>
                <label>Рік випуску:</label><br>
                <input type="number" name="release_year" min="1900" max="{{ date('Y') + 1 }}">
            </div>
            <div>
                <label>Теги:</label><br>
                <select name="tags[]" multiple>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}">{{ $tag->name_ua }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Режисери:</label><br>
                <select name="directors[]" multiple>
                    @foreach ($directors as $person)
                        <option value="{{ $person->id }}">{{ $person->name_ua }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Актори:</label><br>
                <select name="actors[]" multiple>
                    @foreach ($actors as $person)
                        <option value="{{ $person->id }}">{{ $person->name_ua }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Сценаристи:</label><br>
                <select name="writers[]" multiple>
                    @foreach ($writers as $person)
                        <option value="{{ $person->id }}">{{ $person->name_ua }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Композитори:</label><br>
                <select name="composers[]" multiple>
                    @foreach ($composers as $person)
                        <option value="{{ $person->id }}">{{ $person->name_ua }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Дата початку показу:</label><br>
                <input type="datetime-local" name="watch_start">
            </div>
            <div>
                <label>Дата кінця показу:</label><br>
                <input type="datetime-local" name="watch_end">
            </div>
            <div>
                <button type="submit">Зберегти</button>
                <a href="{{ route('admin.movies.index') }}">Скасувати</a>
            </div>
        </form>
    </div>
</x-app-layout>
