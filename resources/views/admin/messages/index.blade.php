@extends('layouts.admin')

@section('content')
    <div class="max-w-7xl mx-auto mt-10">

        <!-- Message de succès -->
        @if (session('success'))
            <div class="bg-green-100 border-t-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg">
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Section de titre -->
        <div class="mb-6 bg-white shadow-sm rounded-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
                <svg class="w-8 h-8 text-yellow-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path
                        d="M10 15l-5.878 3.09 1.122-6.545L.488 6.91l6.564-.955L10 .5l2.948 5.455 6.564.955-4.756 4.635 1.122 6.545z" />
                </svg>
                Liste des Messages envoyés par les visiteurs du site
            </h2>

            <!-- Statistiques -->
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-blue-50 p-3 rounded-lg">
                    <p class="text-sm text-gray-600">Total messages</p>
                    <p class="text-xl font-bold text-blue-600">{{ $messages->total() }}</p>
                </div>
                <div class="bg-green-50 p-3 rounded-lg">
                    <p class="text-sm text-gray-600">Aujourd'hui</p>
                    <p class="text-xl font-bold text-green-600">{{ $messages->where('created_at', '>=', today())->count() }}</p>
                </div>
                <div class="bg-purple-50 p-3 rounded-lg">
                    <p class="text-sm text-gray-600">Cette semaine</p>
                    <p class="text-xl font-bold text-purple-600">{{ $messages->where('created_at', '>=', now()->startOfWeek())->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Section de recherche et filtres -->
        <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
            <form method="GET" action="{{ route('messages.index') }}" class="space-y-4">

                <!-- Barre de recherche principale -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Rechercher par nom, email ou message..."
                                   class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                        Rechercher
                    </button>
                </div>

                <!-- Filtres avancés -->
                <div class="border-t pt-4">
                    <button type="button" id="toggleFilters" class="text-sm text-gray-600 hover:text-gray-800 flex items-center gap-2">
                        <svg id="filterIcon" class="w-4 h-4 transition-transform" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                        Filtres avancés
                    </button>

                    <div id="advancedFilters" class="hidden mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <!-- Filtre par date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                            <input type="date"
                                   name="date_from"
                                   value="{{ request('date_from') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                            <input type="date"
                                   name="date_to"
                                   value="{{ request('date_to') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </div>

                        <!-- Filtre avec/sans email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <select name="has_email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="">Tous</option>
                                <option value="1" {{ request('has_email') == '1' ? 'selected' : '' }}>Avec email</option>
                                <option value="0" {{ request('has_email') == '0' ? 'selected' : '' }}>Sans email</option>
                            </select>
                        </div>

                        <!-- Tri -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Trier par</label>
                            <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="created_at_desc" {{ request('sort') == 'created_at_desc' ? 'selected' : '' }}>Plus récent</option>
                                <option value="created_at_asc" {{ request('sort') == 'created_at_asc' ? 'selected' : '' }}>Plus ancien</option>
                                <option value="nom_asc" {{ request('sort') == 'nom_asc' ? 'selected' : '' }}>Nom A-Z</option>
                                <option value="nom_desc" {{ request('sort') == 'nom_desc' ? 'selected' : '' }}>Nom Z-A</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                @if(request()->hasAny(['search', 'date_from', 'date_to', 'has_email', 'sort']))
                    <div class="flex justify-between items-center pt-4 border-t">
                        <div class="text-sm text-gray-600">
                            {{ $messages->total() }} résultat(s) trouvé(s)
                            @if(request('search'))
                                pour "{{ request('search') }}"
                            @endif
                        </div>
                        <a href="{{ route('messages.index') }}" class="text-sm text-red-600 hover:text-red-800 flex items-center gap-1">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                            Réinitialiser
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <!-- Version mobile : cards -->
        <div class="block sm:hidden space-y-4">
            @forelse ($messages as $message)
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <h3 class="text-sm font-medium text-gray-900">{{ $message->nom }}</h3>
                            @if($message->email)
                                <p class="text-xs text-blue-600">{{ $message->email }}</p>
                            @endif
                        </div>
                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($message->created_at)->format('d/m/Y H:i') }}</span>
                    </div>
                    <p class="text-sm text-gray-600 mb-2 line-clamp-3">{{ Str::limit($message->message, 150) }}</p>
                    <div class="mt-4 pt-3 border-t border-gray-100 flex justify-around">
                        <a href="{{ route('messages.show', $message->id) }}" class="text-blue-500 hover:text-blue-700">
                            <i class="fas fa-eye text-lg"></i>
                        </a>

                        @if ($message->email)
                            <button onclick="openEmailClient('{{ $message->email }}', '{{ $message->nom ?? '' }}', '{{ $message->created_at->format('d/m/Y') }}')"
                                    class="text-green-500 hover:text-green-700" title="Répondre par email">
                                <i class="fas fa-envelope text-lg"></i>
                            </button>
                        @endif

                        <form action="{{ route('messages.destroy', $message->id) }}" method="POST" class="inline-block"
                              onsubmit="event.preventDefault(); confirmDelete(this);">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700">
                                <i class="fas fa-trash text-lg"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white border border-gray-200 rounded-lg p-6 text-center text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m13-8v.01M6 9v.01" />
                    </svg>
                    @if(request()->hasAny(['search', 'date_from', 'date_to', 'has_email']))
                        <p>Aucun message trouvé pour ces critères de recherche.</p>
                        <a href="{{ route('messages.index') }}" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">Voir tous les messages</a>
                    @else
                        <p>Aucun message trouvé.</p>
                    @endif
                </div>
            @endforelse
        </div>

        <!-- Version desktop : table -->
        <div class="hidden sm:block overflow-hidden bg-white sm:rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nom / Email
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Message
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Date d'envoi
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($messages as $message)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $message->nom }}</div>
                                    @if($message->email)
                                        <div class="text-sm text-blue-600">{{ $message->email }}</div>
                                    @else
                                        <div class="text-sm text-gray-400">Pas d'email</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-md">
                                    {{ Str::limit($message->message, 100) }}
                                    @if(strlen($message->message) > 100)
                                        <button onclick="toggleFullMessage({{ $message->id }})"
                                                class="text-blue-500 hover:text-blue-700 text-xs ml-1">
                                            ... Voir plus
                                        </button>
                                        <div id="fullMessage{{ $message->id }}" class="hidden mt-2 text-sm bg-gray-50 p-3 rounded">
                                            {{ $message->message }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div class="flex flex-col">
                                    <span>{{ $message->created_at->format('d/m/Y') }}</span>
                                    <span class="text-xs text-gray-400">{{ $message->created_at->format('H:i') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('messages.show', $message->id) }}"
                                       class="text-blue-500 hover:text-blue-700" title="Voir le détail">
                                        <i class="fas fa-eye text-lg"></i>
                                    </a>

                                    @if ($message->email)
                                        <button onclick="openEmailClient('{{ $message->email }}', '{{ $message->nom ?? '' }}', '{{ $message->created_at->format('d/m/Y') }}')"
                                                class="text-green-500 hover:text-green-700" title="Répondre par email">
                                            <i class="fas fa-envelope text-lg"></i>
                                        </button>
                                    @endif

                                    <form action="{{ route('messages.destroy', $message->id) }}" method="POST"
                                          class="inline-block" onsubmit="event.preventDefault(); confirmDelete(this);">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700" title="Supprimer">
                                            <i class="fas fa-trash text-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m13-8v.01M6 9v.01" />
                                </svg>
                                @if(request()->hasAny(['search', 'date_from', 'date_to', 'has_email']))
                                    <p>Aucun message trouvé pour ces critères de recherche.</p>
                                    <a href="{{ route('messages.index') }}" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">Voir tous les messages</a>
                                @else
                                    <p>Aucun message trouvé.</p>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($messages->hasPages())
            <div class="mt-6 flex justify-center">
                {{ $messages->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <script>
        // Fonction pour basculer les filtres avancés
        function toggleFilters() {
            const filters = document.getElementById('advancedFilters');
            const icon = document.getElementById('filterIcon');

            if (filters.classList.contains('hidden')) {
                filters.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            } else {
                filters.classList.add('hidden');
                icon.style.transform = 'rotate(0deg)';
            }
        }

        // Fonction pour afficher le message complet
        function toggleFullMessage(messageId) {
            const fullMessage = document.getElementById(`fullMessage${messageId}`);
            const button = event.target;

            if (fullMessage.classList.contains('hidden')) {
                fullMessage.classList.remove('hidden');
                button.textContent = ' Voir moins';
            } else {
                fullMessage.classList.add('hidden');
                button.textContent = '... Voir plus';
            }
        }

        // Fonction pour ouvrir le client email
        function openEmailClient(email, name, date) {
            const subject = `Réponse à votre message du ${date}`;
            const body = `Bonjour ${name || 'Monsieur/Madame'},

            Merci pour votre message.

            Cordialement,
            Équipe Douxelia`;

            const mailtoLink = `mailto:${email}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;

            try {
                window.open(mailtoLink);


                setTimeout(() => {
                    if (!document.hasFocus()) {
                        return;
                    }

                    const choice = confirm(`Le client email ne s'est pas ouvert automatiquement.\n\nVoulez-vous copier l'adresse email (${email}) dans le presse-papiers ?`);
                    if (choice) {
                        navigator.clipboard.writeText(email).then(() => {
                            alert('Adresse email copiée !');
                        });
                    }
                },3000);

            } catch (error) {
                navigator.clipboard.writeText(email).then(() => {
                    alert(`Impossible d'ouvrir le client email.\nAdresse copiée : ${email}`);
                });
            }
        }

        // Fonction de confirmation de suppression
        function confirmDelete(form) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Êtes-vous sûr ?',
                    text: 'Cette action est irréversible !',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Oui, supprimer !',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            } else {
                if (confirm('Êtes-vous sûr de vouloir supprimer ce message ?')) {
                    form.submit();
                }
            }
        }


        document.addEventListener('DOMContentLoaded', function() {

            document.getElementById('toggleFilters').addEventListener('click', toggleFilters);

            const autoSubmitSelects = document.querySelectorAll('select[name="sort"], select[name="has_email"]');
            autoSubmitSelects.forEach(select => {
                select.addEventListener('change', function() {
                    this.form.submit();
                });
            });
            
        });
    </script>

@endsection
