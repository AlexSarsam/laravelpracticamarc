<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-purple-700 leading-tight">
            🛡️ Admin · Usuarios
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">ID</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">Nombre</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">Email</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">Rol</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">Posts</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-600">Comentarios</th>
                            <th class="text-center py-3 px-4 font-semibold text-gray-600">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-3 px-4 text-gray-500">{{ $user->id }}</td>
                                <td class="py-3 px-4 font-medium text-gray-800">{{ $user->name }}</td>
                                <td class="py-3 px-4 text-gray-600">{{ $user->email }}</td>
                                <td class="py-3 px-4">
                                    @if($user->role === 'admin')
                                        <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full font-medium">Admin</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full font-medium">User</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center text-gray-600">{{ $user->posts_count }}</td>
                                <td class="py-3 px-4 text-center text-gray-600">{{ $user->comments_count }}</td>
                                <td class="py-3 px-4 text-center">
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                              onsubmit="return confirm('¿Eliminar usuario {{ $user->name }}? Esto eliminará todos sus posts y comentarios.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-lg" title="Eliminar">🗑️</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">Tú</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-8 text-center text-gray-500">No hay usuarios.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-4">
                    {{ $users->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
