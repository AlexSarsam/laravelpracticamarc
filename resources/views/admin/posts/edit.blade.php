<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-purple-700 leading-tight">
                🛡️ Admin · Editar Post
            </h2>
            <a href="{{ route('admin.posts.index') }}" class="text-sm text-purple-600 hover:text-purple-800">
                ← Volver a posts
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-md p-8">
                <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Título *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-purple-500 focus:border-purple-500 @error('title') border-red-500 @enderror">
                        @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="mb-6">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Contenido *</label>
                        <textarea id="content" name="content" rows="10"
                                  class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-purple-500 focus:border-purple-500 @error('content') border-red-500 @enderror">{{ old('content', $post->content) }}</textarea>
                        @error('content')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="mb-6">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Estado *</label>
                        <select id="status" name="status"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-purple-500 focus:border-purple-500">
                            <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Publicado</option>
                            <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Borrador</option>
                        </select>
                    </div>

                    @if($post->image)
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-700 mb-2">Imagen actual:</p>
                            <img src="{{ Storage::url($post->image) }}" alt="Imagen actual" class="max-w-xs rounded-lg border">
                        </div>
                    @endif

                    <div class="mb-6">
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-1">
                            {{ $post->image ? 'Cambiar imagen (opcional)' : 'Imagen (opcional)' }}
                        </label>
                        <input type="file" id="image" name="image" accept="image/*"
                               class="w-full border-gray-300 rounded-lg shadow-sm"
                               onchange="previewImage(this, 'preview')">
                        @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        <img id="preview" class="mt-3 max-w-xs rounded-lg hidden" alt="Vista previa">
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-8 rounded-lg transition">
                            Actualizar post
                        </button>
                        <a href="{{ route('admin.posts.index') }}"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-8 rounded-lg transition">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => { preview.src = e.target.result; preview.classList.remove('hidden'); };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>
