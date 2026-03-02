@extends('admin.layouts.app')

@section('content')

<div class="py-6 px-4">
    <div class="max-w-7xl mx-auto">

        {{-- Titre et compteur --}}
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold text-gray-800">Gestion des Abonnés à la Newsletter</h1>
            <span class="text-sm text-gray-500">Total : {{ $subscribers->total() }}</span>
        </div>

        {{-- Messages flash --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-800 rounded">
                {{ session('error') }}
            </div>
        @endif

        {{-- Formulaire d'envoi d'email --}}
<form action="{{ route('admin.newsletter.sendEmail') }}" method="POST" enctype="multipart/form-data" class="mb-6">
            @csrf
            <div class="form-group mb-2">
                <label for="subject">Sujet :</label>
                <input type="text" name="subject" class="form-control w-full" required>
            </div>
            <div class="form-group mb-2">
                <label for="message">Message :</label>
                <textarea name="message" class="form-control w-full" rows="6" required></textarea>
            </div>
            <div class="form-group mb-2">
    <label for="attachment">Pièce jointe (image ou fichier) :</label>
    <input type="file" name="attachment" class="form-control w-full">
</div>
            <button type="submit" class="btn btn-success">
                📧 Envoyer à tous les abonnés actifs
            </button>
        </form>

        {{-- Bouton Export CSV --}}
        <div class="mb-4">
            <a href="{{ route('admin.newsletter.export') }}"
               class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded inline-block">
                📥 Exporter la liste (.csv)
            </a>
        </div>

        {{-- Tableau des abonnés --}}
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-100 text-gray-700 text-sm font-semibold">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Statut</th>
                        <th class="px-6 py-3">Date d'inscription</th>
                        <th class="px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm text-gray-800">
                    @forelse($subscribers as $subscriber)
                    <tr>
                        <td class="px-6 py-4">{{ $subscriber->id }}</td>
                        <td class="px-6 py-4">{{ $subscriber->email }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $subscriber->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $subscriber->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ $subscriber->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                {{-- Activer / Désactiver --}}
                                <form action="{{ route('admin.newsletter.toggle', $subscriber->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="px-3 py-1 text-white text-xs rounded {{ $subscriber->is_active ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-600 hover:bg-green-700' }}">
                                        {{ $subscriber->is_active ? 'Désactiver' : 'Activer' }}
                                    </button>
                                </form>

                                {{-- Supprimer --}}
                                <form action="{{ route('admin.newsletter.destroy', $subscriber->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs rounded">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center px-6 py-4 text-gray-500">Aucun abonné trouvé.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $subscribers->links() }}
        </div>
    </div>
</div>

@endsection
