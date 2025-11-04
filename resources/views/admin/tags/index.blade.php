<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Теги</h1>
            <a href="{{ route('admin.tags.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                + Додати тег
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 bg-green-100 text-green-800 p-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if ($tags->count())
            <table class="w-full border-collapse bg-white shadow rounded-lg overflow-hidden">
                <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="p-3 border-b">ID</th>
                    <th class="p-3 border-b">Назва (укр)</th>
                    <th class="p-3 border-b">Назва (англ)</th>
                    <th class="p-3 border-b">Слаг</th>
                    <th class="p-3 border-b">Кількість використань</th>
                    <th class="p-3 border-b text-center">Дії</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($tags as $tag)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 border-b">{{ $tag->id }}</td>
                        <td class="p-3 border-b">{{ $tag->name_ua }}</td>
                        <td class="p-3 border-b">{{ $tag->name_en }}</td>
                        <td class="p-3 border-b text-gray-500">{{ $tag->slug }}</td>
                        <td class="p-3 border-b text-gray-500">{{ $tag->usage_count }}</td>
                        <td class="p-3 border-b text-center">
                            <form action="{{ route('admin.tags.destroy', $tag->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Видалити цей тег?')"
                                        class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                    Видалити
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="mt-6">
                {{ $tags->links() }}
            </div>
        @else
            <p class="text-gray-600">Поки що тегів немає.</p>
        @endif
    </div>
</x-app-layout>
