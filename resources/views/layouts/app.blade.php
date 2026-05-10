<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Echo-Lubum')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('head')
</head>

<body class="bg-gray-50 font-sans leading-normal tracking-normal">

    <nav class="bg-indigo-700 p-6 shadow-lg mb-10">
        <div class="container mx-auto flex items-center justify-between">
            <h1 class="text-white text-3xl font-bold tracking-tight">Echo-Lubum</h1>
            <span class="text-indigo-100 text-sm">Découvrez Lubumbashi</span>
        </div>
    </nav>

    <main class="container mx-auto px-4 lg:px-20">
        @yield('content')
    </main>

    <footer class="mt-20 py-10 border-t border-gray-200 text-center text-gray-400 text-sm">
        &copy; 2026 Echo-Lubum. Plateforme de gestion des événements.
    </footer>

    <!-- Toast container + script -->
    <div id="toast-container" class="fixed top-6 right-6 z-50"></div>

    <script>
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const toast = document.createElement('div');
            toast.className = 'max-w-sm w-full ' + (type === 'success' ? 'bg-green-50 border-green-100 text-green-800' : 'bg-red-50 border-red-100 text-red-800') + ' border p-3 rounded shadow-lg transform transition-all duration-300 opacity-0 translate-y-2';
            toast.innerHTML = `<div class="flex items-start gap-3"><div class="flex-1 text-sm">${message}</div><button class=\"ml-3 text-xs font-semibold\">✕</button></div>`;

            container.appendChild(toast);

            requestAnimationFrame(() => {
                toast.classList.remove('opacity-0', 'translate-y-2');
            });

            toast.querySelector('button').addEventListener('click', () => {
                hideToast(toast);
            });

            setTimeout(() => hideToast(toast), 4000);
        }

        function hideToast(el) {
            el.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => el.remove(), 300);
        }
    </script>

    @if(session('success'))
        <script>document.addEventListener('DOMContentLoaded', function(){ showToast(@json(session('success')), 'success'); });</script>
    @endif

    @if(session('error'))
        <script>document.addEventListener('DOMContentLoaded', function(){ showToast(@json(session('error')), 'error'); });</script>
    @endif

    @stack('scripts')
</body>

</html>
