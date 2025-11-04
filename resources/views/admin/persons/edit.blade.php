<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Редагувати персону') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto p-6">
        <form action="{{ route('admin.persons.update', $person->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-medium mb-1">Тип:</label>
                <select name="role" class="w-full border rounded p-2" required>
                    <option value="director" {{ $person->role === 'director' ? 'selected' : '' }}>Режисер</option>
                    <option value="writer" {{ $person->role === 'writer' ? 'selected' : '' }}>Сценарист</option>
                    <option value="actor" {{ $person->role === 'actor' ? 'selected' : '' }}>Актор</option>
                    <option value="composer" {{ $person->role === 'composer' ? 'selected' : '' }}>Композитор</option>
                </select>
            </div>
            <div>
                <label class="block font-medium mb-1">Ім’я (українською):</label>
                <input type="text" name="name_ua" value="{{ old('name_ua', $person->name_ua) }}" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block font-medium mb-1">Ім’я (англійською):</label>
                <input type="text" name="name_en" value="{{ old('name_en', $person->name_en) }}" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block font-medium mb-1">Фото:</label>
                @if ($person->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $person->image) }}" alt="Фото" class="h-24 rounded">
                    </div>
                @endif
                <input type="file" name="photo" class="w-full border rounded p-2" accept="image/*">
                <p class="text-sm text-gray-500 mt-1">Завантаж нове фото, щоб замінити існуюче</p>
            </div>
            <div>
                <label class="block font-medium mb-1">Теги:</label>
                <select name="tags[]" class="w-full border rounded p-2" multiple>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}" {{ in_array($tag->id, $person->tags->pluck('id')->toArray()) ? 'selected' : '' }}>
                            {{ $tag->name_ua }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end">
                <a href="{{ route('admin.persons.index') }}" class="px-4 py-2 bg-gray-300 rounded mr-2">Назад</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Оновити</button>
            </div>
        </form>
    </div>
</x-app-layout>
