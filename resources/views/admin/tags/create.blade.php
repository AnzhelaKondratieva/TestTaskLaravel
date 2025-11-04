<x-app-layout>
    <div class="max-w-lg mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Додати тег</h1>

        <form action="{{ route('admin.tags.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block mb-1 font-semibold">Назва (укр)</label>
                <input type="text" name="name_ua" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-semibold">Назва (англ)</label>
                <input type="text" name="name_en" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-semibold">Slug (опціонально)</label>
                <input type="text" name="slug" class="w-full border rounded p-2" placeholder="(генерується автоматично)">
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Зберегти
            </button>
        </form>
    </div>
</x-app-layout>
