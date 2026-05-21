<x-app-layout>

<div class="p-6">

    <h1 class="text-2xl font-bold">
        {{ $post->title }}
    </h1>

    <p>
        {{ $post->content }}
    </p>

</div>

@foreach($post->attachments as $file)

<div>

    <a href="{{ asset('storage/' . $file->path) }}"
       target="_blank">

        {{ $file->original_name }}

    </a>

    <small>
        ({{ number_format($file->size / 1024, 2) }} KB)
    </small>

</div>

@endforeach

</x-app-layout>