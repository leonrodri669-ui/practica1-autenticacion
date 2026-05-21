<x-app-layout>

    <div class="p-6">

        <a href="{{ route('posts.create') }}"
           class="bg-blue-500 text-white px-4 py-2 rounded">
            Nuevo Post
        </a>

        <table class="table-auto w-full mt-4 border">

            <thead>

                <tr>
                    <th class="border p-2">ID</th>

                    <th class="border p-2">Título</th>

                    <th class="border p-2">Categoría</th>

                    <th class="border p-2">Autor</th>

                    <th class="border p-2">Archivos</th>

                    <th class="border p-2">Acciones</th>
                </tr>

            </thead>

            <tbody>

                @foreach($posts as $post)

                <tr>

                    <td class="border p-2">
                        {{ $post->id }}
                    </td>

                    <td class="border p-2">
                        {{ $post->title }}
                    </td>

                    <td class="border p-2">
                        {{ $post->category->name }}
                    </td>

                    <td class="border p-2">
                        {{ $post->author->name }}
                    </td>

                    {{-- ARCHIVOS --}}
                    <td class="border p-2">

                        @forelse($post->attachments as $file)

                            <div>

                                <a href="{{ asset('storage/' . $file->path) }}"
                                   target="_blank"
                                   class="text-blue-500 underline">

                                    {{ $file->original_name }}

                                </a>

                            </div>

                        @empty

                            <span class="text-gray-500">
                                Sin archivos
                            </span>

                        @endforelse

                    </td>

                    {{-- ACCIONES --}}
                    <td class="border p-2">

                        <a href="{{ route('posts.show', $post) }}"
                           class="text-green-600">

                            Ver

                        </a>

                        |

                        <a href="{{ route('posts.edit', $post) }}"
                           class="text-yellow-600">

                            Editar

                        </a>

                        |

                        <form action="{{ route('posts.destroy', $post) }}"
                              method="POST"
                              class="inline">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="text-red-600">

                                Eliminar

                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</x-app-layout>