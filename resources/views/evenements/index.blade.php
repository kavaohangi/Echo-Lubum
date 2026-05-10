@extends('layouts.app')

@section('title', 'Événements')

@section('content')
        <!-- Toast container (toasts auto-show via JS) -->
        <div id="toast-container" class="fixed top-6 right-6 z-50"></div>

        <script>
            function showToast(message, type = 'success') {
                const container = document.getElementById('toast-container');
                if (!container) return;

                const toast = document.createElement('div');
                toast.className = 'max-w-sm w-full ' + (type === 'success' ? 'bg-green-50 border-green-100 text-green-800' : 'bg-red-50 border-red-100 text-red-800') + ' border p-3 rounded shadow-lg transform transition-all duration-300 opacity-0 translate-y-2';
                toast.innerHTML = `<div class="flex items-start gap-3"><div class="flex-1 text-sm">${message}</div><button class=\"ml-3 text-xs font-semibold\">✕</button></div>`;

                container.appendChild(toast);

                // allow DOM to render then animate in
                requestAnimationFrame(() => {
                    toast.classList.remove('opacity-0', 'translate-y-2');
                });

                // close on click of X
                toast.querySelector('button').addEventListener('click', () => {
                    hideToast(toast);
                });

                // auto-hide after 4s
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
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 border-b pb-4 border-gray-200 w-full">
            <div class="flex items-center gap-4">
                <h2 class="text-2xl font-extrabold text-gray-800 uppercase tracking-wide">Événements à Venir</h2>
                <p class="text-gray-500 italic mt-2 md:mt-0">{{ count($evenements) }} événement(s) trouvé(s)</p>
            </div>

            <div class="mt-4 md:mt-0">
                <a href="/evenements/creer" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded shadow hover:bg-green-700">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Ajouter
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($evenements as $evenement)
                <x-event-card :event="$evenement" />
            @endforeach
        </div>
    </div>

@endsection

