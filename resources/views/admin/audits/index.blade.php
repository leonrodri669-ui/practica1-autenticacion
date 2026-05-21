@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold text-gray-800">
            Registro de Auditoría
        </h1>

    </div>

    <div class="bg-white shadow rounded-2xl border overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full border-collapse">

                <thead>

                    <tr class="bg-gray-100 text-gray-700">

                        <th class="p-4 text-left">
                            Usuario
                        </th>

                        <th class="p-4 text-left">
                            Modelo
                        </th>

                        <th class="p-4 text-left">
                            ID
                        </th>

                        <th class="p-4 text-left">
                            Acción
                        </th>

                        <th class="p-4 text-left">
                            IP
                        </th>

                        <th class="p-4 text-left">
                            Fecha
                        </th>

                        <th class="p-4 text-left">
                            Detalles
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($audits as $audit)

                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-4">
                                {{ $audit->user_name }}
                            </td>

                            <td class="p-4">
                                {{ $audit->model_type }}
                            </td>

                            <td class="p-4">
                                {{ $audit->model_id }}
                            </td>

                            <td class="p-4">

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

                            <td class="p-4">
                                {{ $audit->ip_address }}
                            </td>

                            <td class="p-4">
                                {{ $audit->created_at->format('d/m/Y H:i:s') }}
                            </td>

                            <td class="p-4">

                                <a href="{{ route('admin.audits.show', $audit) }}"
                                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">

                                    Ver

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="text-center p-6 text-gray-500">

                                Sin registros

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-6">

        {{ $audits->links() }}

    </div>

</div>

@endsection