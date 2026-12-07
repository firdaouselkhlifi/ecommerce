<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un utilisateur - Maison Élégance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex">

    <aside class="w-64 bg-slate-900 text-white min-h-screen p-5 hidden md:block">
        <div class="text-xl font-bold mb-8">Maison Élégance</div>
        <nav class="space-y-2 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-slate-800 text-slate-300">Tableau de bord</a>
            <a href="{{ route('products.create') }}" class="block px-3 py-2 rounded hover:bg-slate-800 text-slate-300">+ Ajouter un produit</a>
            <a href="{{ route('products.manage') }}" class="block px-3 py-2 rounded hover:bg-slate-800 text-slate-300">+ Gérer les produits</a>
            <a href="{{ route('admin.users.create') }}" class="block px-3 py-2 rounded bg-indigo-600 text-white font-medium">+ Ajouter un utilisateur</a>
        </nav>
    </aside>

    <main class="flex-1 p-6 md:p-10">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Ajouter un utilisateur</h1>

        @if(session('success'))
            <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}" class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 max-w-xl space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nom complet</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Mot de passe</label>
                <input type="password" name="password" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Rôle</label>
                <select name="role" class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="user">Utilisateur</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="pt-2">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm">
                    Enregistrer
                </button>
            </div>
        </form>
    </main>

</body>
</html>