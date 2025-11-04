<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Список персон') }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto">
        <h3 class="text-lg font-bold mb-4">Усі персони</h3>

        <a href="{{ route('admin.persons.create') }}" class="inline-block mb-4 px-3 py-1 bg-blue-600 text-white rounded">
            Додати персону
        </a>
        <table class="w-full border-collapse border border-gray-400">
            <thead>
            <tr class="bg-gray-100">
                <th class="border border-gray-400 px-2 py-1 text-left">ID</th>
                <th class="border border-gray-400 px-2 py-1 text-left">Назва (укр)</th>
                <th class="border border-gray-400 px-2 py-1 text-left">Роль</th>
            </tr>
            </thead>
            <tbody>
            @forelse($persons as $person)
                <tr>
                    <td class="border border-gray-400 px-2 py-1">{{ $person->id }}</td>
                    <td class="border border-gray-400 px-2 py-1">{{ $person->name_ua }}</td>
                    <td class="border border-gray-400 px-2 py-1">{{ $person->role }}</td>
                    <td class="border border-gray-400 px-2 py-1">
                        <a href="{{ route('admin.persons.edit', $person) }}">Редагувати</a> |
                        <form action="{{ route('admin.persons.destroy', $person) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Видалити персону?')">Видалити</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="border border-gray-400 px-2 py-2 text-center text-gray-600">
                        Немає персон
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $persons->links() }}
        </div>
    </div>
</x-app-layout>
