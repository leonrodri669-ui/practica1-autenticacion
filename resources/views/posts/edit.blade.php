<x-app-layout>

<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">
        Editar Post
    </h1>

    <form action="{{ route('posts.update', $post) }}" method="POST">

        @csrf
        @method('PUT')

        {{-- TITULO --}}
        <div class="mb-4">

            <label class="block font-bold">
                Título
            </label>

            <input type="text"
                   name="title"
                   value="{{ old('title', $post->title) }}"
                   class="border w-full p-2 rounded">

            @error('title')
                <p class="text-red-500">
                    {{ $message }}
                </p>
            @enderror

        </div>

        {{-- CONTENIDO --}}
        <div class="mb-4">

            <label class="block font-bold">
                Contenido
            </label>

            <textarea name="content"
                      class="border w-full p-2 rounded"
                      rows="5">{{ old('content', $post->content) }}</textarea>

            @error('content')
                <p class="text-red-500">
                    {{ $message }}
                </p>
            @enderror

        </div>

        {{-- CATEGORIA --}}
        <div class="mb-4">

            <label class="block font-bold">
                Categoría
            </label>

            <select name="category_id"
                    class="border w-full p-2 rounded">

                @foreach($categories as $category)

                    <option value="{{ $category->id }}"
                        {{ $post->category_id == $category->id ? 'selected' : '' }}>

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

        </div>

        {{-- TAGS --}}
        <div class="mb-4">

            <label class="block font-bold">
                Tags
            </label>

            @foreach($tags as $tag)

                <div>

                    <input type="checkbox"
                           name="tags[]"
                           value="{{ $tag->id }}"

                           {{ $post->tags->contains($tag->id) ? 'checked' : '' }}>

                    {{ $tag->name }}

                </div>

            @endforeach

        </div>

        {{-- FECHA --}}
        <div class="mb-4">

            <label class="block font-bold">
                Fecha publicación
            </label>

            <input type="datetime-local"
                   name="published_at"
                   value="{{ old('published_at', $post->published_at) }}"
                   class="border w-full p-2 rounded">

        </div>

        {{-- BOTON --}}
        <button type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded">

            Actualizar

        </button>

    </form>

</div>

</x-app-layout>