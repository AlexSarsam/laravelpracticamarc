<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-purple-700 leading-tight">
            🛡️ Admin · Comentarios
        </h2>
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
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">Autor</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">Post</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">Contenido</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">Fecha</th>
                            <th class="text-center py-3 px-4 font-semibold text-gray-600">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($comments as $comment)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-3 px-4 text-gray-500">{{ $comment->id }}</td>
                                <td class="py-3 px-4 font-medium text-gray-800">{{ $comment->author->name }}</td>
                                <td class="py-3 px-4">
                                    <a href="{{ route('posts.show', $comment->post) }}" class="text-blue-600 hover:text-blue-800">
                                        {{ Str::limit($comment->post->title, 40) }}
                                    </a>
                                </td>
                                <td class="py-3 px-4 text-gray-600">{{ Str::limit($comment->content, 80) }}</td>
                                <td class="py-3 px-4 text-gray-500">{{ $comment->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-3 px-4 text-center">
                                    <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST"
                                          onsubmit="return confirm('¿Eliminar este comentario?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-lg" title="Eliminar">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-8 text-center text-gray-500">No hay comentarios.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-4">
                    {{ $comments->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
