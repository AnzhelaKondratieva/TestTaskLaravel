<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Додати персону') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto p-6">
        <form action="{{ route('admin.persons.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block font-medium mb-1">Тип:</label>
                <select name="role" class="w-full border rounded p-2" required>
                    <option value="">Оберіть тип</option>
                    <option value="director">Режисер</option>
                    <option value="writer">Сценарист</option>
                    <option value="actor">Актор</option>
                    <option value="composer">Композитор</option>
                </select>
            </div>
            <div>
                <label class="block font-medium mb-1">Ім’я (українською):</label>
                <input type="text" name="name_ua" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block font-medium mb-1">Ім’я (англійською):</label>
                <input type="text" name="name_en" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block font-medium mb-1">Фото:</label>
                <input type="file" name="photo" class="w-full border rounded p-2" accept="image/*">
            </div>
            <div>
                <label class="block font-medium mb-1">Теги:</label>
                <select name="tags[]" class="w-full border rounded p-2" multiple>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}">{{ $tag->name_ua }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end">
                <a href="{{ route('admin.persons.index') }}" class="px-4 py-2 bg-gray-300 rounded mr-2">Назад</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Зберегти</button>
            </div>
        </form>
    </div>
</x-app-layout>
