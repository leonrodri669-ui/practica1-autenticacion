@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

    <h1 class="text-3xl font-bold mb-8 text-gray-800">
        Dashboard Administrativo
    </h1>

    {{-- CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

        <div class="bg-white shadow rounded-2xl p-6 border">
            <h5 class="text-gray-500 text-sm">
                Total Posts
            </h5>

            <p class="text-4xl font-bold text-blue-600 mt-2">
                {{ $total_posts }}
            </p>
        </div>

        <div class="bg-white shadow rounded-2xl p-6 border">
            <h5 class="text-gray-500 text-sm">
                Total Usuarios
            </h5>

            <p class="text-4xl font-bold text-green-600 mt-2">
                {{ $total_users }}
            </p>
        </div>

        <div class="bg-white shadow rounded-2xl p-6 border">
            <h5 class="text-gray-500 text-sm">
                Total Comentarios
            </h5>

            <p class="text-4xl font-bold text-purple-600 mt-2">
                {{ $total_comments }}
            </p>
        </div>

    </div>

    {{-- TABLAS --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- POSTS --}}
        <div class="bg-white shadow rounded-2xl p-6 border">

            <h3 class="text-xl font-semibold mb-4 text-gray-700">
                Posts Recientes
            </h3>

            <div class="overflow-x-auto">

                <table class="w-full border-collapse">

                    <thead>

                        <tr class="bg-gray-100">

                            <th class="p-3 text-left">
                                Título
                            </th>

                            <th class="p-3 text-left">
                                Autor
                            </th>

                            <th class="p-3 text-left">
                                Fecha
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recent_posts as $post)

                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-3">
                                    {{ $post->title }}
                                </td>

                                <td class="p-3">
                                    {{ $post->author->name }}
                                </td>

                                <td class="p-3">
                                    {{ $post->created_at->format('d/m/Y') }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3"
                                    class="text-center p-4 text-gray-500">

                                    Sin posts

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- AUDITORIA --}}
        <div class="bg-white shadow rounded-2xl p-6 border">

            <h3 class="text-xl font-semibold mb-4 text-gray-700">
                Auditoría Reciente
            </h3>

            <div class="overflow-x-auto">

                <table class="w-full border-collapse">

                    <thead>

                        <tr class="bg-gray-100">

                            <th class="p-3 text-left">
                                Usuario
                            </th>

                            <th class="p-3 text-left">
                                Acción
                            </th>

                            <th class="p-3 text-left">
                                Modelo
                            </th>

                            <th class="p-3 text-left">
                                Fecha
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recent_audits as $audit)

                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-3">
                                    {{ $audit->user_name }}
                                </td>

                                <td class="p-3">

                                    @if($audit->action === 'create')

                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                            CREATE
                                        </span>

                                    @elseif($audit->action === 'update')

                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                            UPDATE
                                        </span>

                                    @elseif($audit->action === 'delete')

                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                            DELETE
                                        </span>

                                    @endif

                                </td>

                                <td class="p-3">
                                    {{ $audit->model_type }}
                                </td>

                                <td class="p-3">
                                    {{ $audit->created_at->format('d/m/Y H:i') }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4"
                                    class="text-center p-4 text-gray-500">

                                    Sin auditorías

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection