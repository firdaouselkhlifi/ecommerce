<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les utilisateurs - Maison Élégance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex">

    <aside class="w-64 bg-slate-900 text-white min-h-screen p-5 hidden md:block">
        <div class="text-xl font-bold mb-8">Maison Élégance</div>
        <nav class="space-y-2 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-slate-800 text-slate-300">Tableau de bord</a>
            <a href="{{ route('products.create') }}" class="block px-3 py-2 rounded hover:bg-slate-800 text-slate-300">+ Ajouter un produit</a>
            <a href="{{ route('products.manage') }}" class="block px-3 py-2 rounded hover:bg-slate-800 text-slate-300">Gérer les produits</a>
            <a href="{{ route('admin.users.create') }}" class="block px-3 py-2 rounded hover:bg-slate-800 text-slate-300">+ Ajouter un utilisateur</a>
            <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded bg-indigo-600 text-white font-medium">Gérer les utilisateurs</a>
        </nav>
    </aside>

    <main class="flex-1 p-6 md:p-10">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Gérer les utilisateurs</h1>
            <a href="{{ route('admin.users.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
                + Ajouter un utilisateur
            </a>
        </div>

        @if(session('success'))
            <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('admin.users.index') }}" class="mb-5 flex gap-2 max-w-md">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher nom ou email..." class="flex-1 border bg-white rounded-lg px-3 py-2 text-sm">
            <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm">Rechercher</button>
        </form>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b text-slate-600">
                    <tr>
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Nom</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Rôle</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($users as $user)
                        <tr>
                            <td class="py-3 px-4">{{ $user->id }}</td>
                            <td class="py-3 px-4 font-medium text-slate-800">{{ $user->name }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $user->email }}</td>
                            <td class="py-3 px-4">{{ $user->role ?? 'user' }}</td>
                            <td class="py-3 px-4 text-right">
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Supprimer cet utilisateur ?')" class="text-rose-600 hover:underline text-xs font-medium">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 px-4 text-center text-slate-500">Aucun utilisateur trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->withQueryString()->links() }}
        </div>
    </main>

</body>
</html>