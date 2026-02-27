<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-purple-700 leading-tight">
                🛡️ Admin · Posts
            </h2>
            <a href="{{ route('admin.posts.create') }}"
               class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg transition">
                + Nuevo Post
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">ID</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">Título</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">Estado</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">Autor</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">Fecha</th>
                            <th class="text-center py-3 px-4 font-semibold text-gray-600">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-3 px-4 text-gray-500">{{ $post->id }}</td>
                                <td class="py-3 px-4">
                                    <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                        {{ Str::limit($post->title, 50) }}
                                    </a>
                                </td>
                                <td class="py-3 px-4">
                                    @if($post->status === 'published')
                                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">Publicado</span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium">Borrador</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-gray-600">{{ $post->author->name }}</td>
                                <td class="py-3 px-4 text-gray-500">{{ $post->created_at->format('d/m/Y') }}</td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('posts.show', $post) }}"
                                           class="text-blue-600 hover:text-blue-800 text-lg" title="Ver">👁️</a>

                                        <a href="{{ route('admin.posts.edit', $post) }}"
                                           class="text-yellow-600 hover:text-yellow-800 text-lg" title="Editar">✏️</a>

                                        <form action="{{ route('admin.posts.toggle', $post) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="text-indigo-600 hover:text-indigo-800 text-lg" title="Toggle estado">
                                                {{ $post->status === 'published' ? '🔒' : '🔓' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline"
                                              onsubmit="return confirm('¿Eliminar este post?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-lg" title="Eliminar">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-8 text-center text-gray-500">No hay posts.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-4">
                    {{ $posts->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
