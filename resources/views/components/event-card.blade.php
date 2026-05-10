<div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl transition-shadow duration-300 border border-gray-100 flex flex-col relative">

    <div class="px-6 py-4 flex-grow">
        <div class="flex justify-between items-start mb-4">
            <span class="inline-block bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded-full uppercase font-bold tracking-wider">
                {{ $event->organisateur }}
            </span>

            @if($event->prix_entree == 0)
            <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-lg border border-green-200 uppercase">Gratuit</span>
            @else
            <span class="bg-red-50 text-red-600 text-xs font-bold px-3 py-1 rounded-lg border border-red-100">
                {{ number_format($event->prix_entree, 0, ',', ' ') }} {{ $event->devise }}
            </span>
            @endif
        </div>

        <h3 class="text-xl font-bold text-gray-900 mb-2 leading-tight">{{ $event->titre }}</h3>
        <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $event->description }}</p>

        <div class="space-y-2 mt-4 pt-4 border-t border-gray-50">
            <div class="flex items-center text-sm text-gray-500">
                <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                {{ $event->lieu }}
            </div>
            <div class="flex items-center text-sm text-gray-500">
                <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                {{ \Carbon\Carbon::parse($event->date_debut)->format('d/m/Y à H:i') }}
            </div>
        </div>
    </div>

    <div class="absolute bottom-3 right-3 flex items-center space-x-2">
        <a href="/evenements/{{ $event->id }}/edit" title="Modifier" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white border border-gray-200 shadow hover:bg-indigo-50 focus:outline-none">
            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h6M4 20l6-6 9-9-3-3-9 9-6 6v3h3z" />
            </svg>
        </a>

        <form action="/evenements/{{ $event->id }}" method="POST" onsubmit="return confirm('Confirmer la suppression de cet événement ?');">
            @csrf
            @method('DELETE')
            <button type="submit" title="Supprimer" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white border border-gray-200 shadow hover:bg-red-50 focus:outline-none">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" />
                </svg>
            </button>
        </form>
    </div>

</div>
