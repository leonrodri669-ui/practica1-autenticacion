<x-app-layout>

<div class="p-6">

<form action="{{ route('posts.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div>
        <label>Título</label>

        <input type="text"
               name="title"
               class="border w-full">

        @error('title')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label>Contenido</label>

        <textarea name="content"
                  class="border w-full"></textarea>

        @error('content')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label>Categoría</label>

        <select name="category_id">

            @foreach($categories as $category)

                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>

            @endforeach

        </select>
    </div>

    <div>
        <label>Tags</label>

        @foreach($tags as $tag)

            <div>
                <input type="checkbox"
                       name="tags[]"
                       value="{{ $tag->id }}">

                {{ $tag->name }}
            </div>

        @endforeach

    </div>

    <div>

        <label>
            Archivos (máx 5)
        </label>

        <input type="file"
            name="attachments[]"
            multiple
            accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">

        @error('attachments.*')

            <p>{{ $message }}</p>

        @enderror

    </div>

    <button type="submit"
            class="bg-green-500 text-white px-4 py-2 rounded">
        Guardar
    </button>

</form>

</div>

</x-app-layout>