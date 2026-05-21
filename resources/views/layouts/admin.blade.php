<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Panel Administrativo</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="bg-gray-100 min-h-screen">

    <nav class="bg-gray-900 text-white p-4 shadow">

        <div class="max-w-7xl mx-auto flex justify-between">

            <h1 class="font-bold text-xl">
                Admin Panel
            </h1>

            <div class="space-x-4">

                <a href="/admin/dashboard"
                   class="hover:text-gray-300">

                    Dashboard

                </a>

                <a href="/admin/audits"
                   class="hover:text-gray-300">

                    Auditorías

                </a>

                <a href="/posts"
                   class="hover:text-gray-300">

                    Posts

                </a>

            </div>

        </div>

    </nav>

    <main class="p-6">

        @yield('content')

    </main>

</body>

</html>