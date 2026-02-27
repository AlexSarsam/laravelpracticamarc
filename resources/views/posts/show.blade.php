<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight truncate">
                {{ $post->title }}
            </h2>
            <a href="{{ route('posts.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                ← Volver al blog
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Post Principal -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
                @if($post->image)
                    <img src="{{ Storage::url($post->image) }}"
                         alt="{{ $post->title }}"
                         class="w-full h-64 md:h-96 object-cover">
                @endif

                <div class="p-8">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr($post->author->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $post->author->name }}</p>
                                <p class="text-xs text-gray-500">{{ $post->publish_date->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>

                        @auth
                            @can('update', $post)
                                <div class="flex gap-2">
                                    <a href="{{ route('posts.edit', $post) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm px-3 py-1 rounded transition">
                                        ✏️ Editar
                                    </a>
                                    <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                          onsubmit="return confirm('¿Eliminar este post?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded transition">
                                            🗑️ Eliminar
                                        </button>
                                    </form>
                                </div>
                            @endcan
                        @endauth
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mb-6">{{ $post->title }}</h1>

                    <div class="prose max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($post->content)) !!}
                    </div>
                </div>
            </div>

            <!-- Sección de Comentarios -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    💬 Comentarios ({{ $post->comments->count() }})
                </h3>

                @forelse($post->comments as $comment)
                    <div class="border-b border-gray-100 pb-4 mb-4 last:border-0 last:mb-0">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3 flex-1">
                                <div class="w-8 h-8 rounded-full bg-gray-400 flex items-center justify-center text-white text-xs font-bold shrink-0">
                                    {{ strtoupper(substr($comment->author->name, 0, 1)) }}
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-semibold text-sm text-gray-800">{{ $comment->author->name }}</span>
                                        <span class="text-xs text-gray-400">{{ $comment->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    <p class="text-gray-700 text-sm">{{ $comment->content }}</p>
                                    @if($comment->image)
                                        <img src="{{ Storage::url($comment->image) }}"
                                             alt="Imagen del comentario"
                                             class="mt-2 max-w-xs rounded-lg">
                                    @endif
                                </div>
                            </div>

                            @auth
                                @can('delete', $comment)
                                    <form action="{{ route('comments.destroy', $comment) }}" method="POST"
                                          onsubmit="return confirm('¿Eliminar comentario?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-xs">
                                            🗑️
                                        </button>
                                    </form>
                                @endcan
                            @endauth
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Sé el primero en comentar.</p>
                @endforelse
            </div>

            <!-- Formulario añadir comentario -->
            @auth
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Añadir un comentario</h3>

                    <form action="{{ route('comments.store', $post) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Comentario *</label>
                            <textarea id="content" name="content" rows="4"
                                      class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('content') border-red-500 @enderror"
                                      placeholder="Escribe tu comentario...">{{ old('content') }}</textarea>
                            @error('content')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Imagen (opcional)</label>
                            <input type="file" id="image" name="image" accept="image/*"
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                            Publicar comentario
                        </button>
                    </form>
                </div>
            @else
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <p class="text-gray-600 mb-3">¿Quieres comentar?</p>
                    <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                        Inicia sesión
                    </a>
                </div>
            @endauth

        </div>
    </div>
</x-app-layout>
