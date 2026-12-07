<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des produits</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-white min-h-screen p-5 hidden md:block">
        <div class="text-xl font-bold mb-8 flex items-center gap-2">
            <span class="bg-indigo-600 p-2 rounded-lg">🛍️</span>
            <div>
                <div>Maison Elegance</div>
                <div class="text-xs text-slate-400 font-normal">Espace Admin</div>
            </div>
        </div>

        <nav class="space-y-2 text-sm">
            <a href="{{ url('/') }}" class="block px-3 py-2 rounded hover:bg-slate-800 text-slate-300">🏠 Tableau de bord</a>
            <div class="pt-3 text-xs uppercase text-slate-500 font-semibold">Gestion Boutique</div>
            <a href="{{ route('products.create') }}" class="block px-3 py-2 rounded hover:bg-slate-800 text-slate-300">➕ Ajouter un produit</a>
            <a href="{{ route('products.manage') }}" class="block px-3 py-2 rounded bg-indigo-600 text-white font-medium">📦 Gérer les produits</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 md:p-10">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
                    <span class="text-indigo-600">📦</span> Gestion des produits
                </h1>
                <p class="text-sm text-slate-500">Modifiez, supprimez ou ajoutez des produits</p>
            </div>
            <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-2.5 rounded-lg shadow">
                + Ajouter un produit
            </a>
        </div>

        <!-- Alert Success -->
        @if(session('success'))
            <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg flex items-center gap-2">
                <span>✅</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Card Table -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <!-- Search Bar -->
            <form method="GET" action="{{ route('products.manage') }}" class="flex justify-end mb-4">
                <div class="flex">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un produit..."
                           class="border border-slate-300 rounded-l-lg px-3 py-2 text-sm focus:outline-none focus:border-indigo-500">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-r-lg text-sm hover:bg-indigo-700">🔍</button>
                </div>
            </form>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs uppercase text-slate-500">
                            <th class="py-3 px-4">ID</th>
                            <th class="py-3 px-4">Image</th>
                            <th class="py-3 px-4">Nom du produit</th>
                            <th class="py-3 px-4">Prix (DH)</th>
                            <th class="py-3 px-4">Stock</th>
                            <th class="py-3 px-4">Catégorie</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($products as $product)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 font-medium text-slate-700">{{ $product->id }}</td>
                                <td class="py-3 px-4">
                                    @if($product->image)
                                        <img src="{{ asset('image/' . $product->image) }}" alt="{{ $product->name }}" class="w-12 h-12 object-cover rounded-lg border">
                                    @else
                                        <span class="text-xs text-slate-400">Aucune</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-semibold text-slate-800">{{ $product->name }}</td>
                                <td class="py-3 px-4 text-slate-700">{{ $product->price }} DH</td>
                                <td class="py-3 px-4">
                                    @if($product->stock > 0)
                                        <span class="bg-emerald-100 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">En stock ({{ $product->stock }})</span>
                                    @else
                                        <span class="bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">Rupture</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <span class="bg-indigo-50 text-indigo-700 text-xs font-medium px-2.5 py-1 rounded-full">
                                        {{ $product->category->name ?? 'Sans catégorie' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right space-x-2">
                                    <button type="button"
                                            onclick='openEditModal(@json($product))'
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-2.5 py-1.5 rounded-lg text-xs">
                                        ✏️
                                    </button>
                                    <button type="button"
                                            onclick="openDeleteModal({{ $product->id }})"
                                            class="bg-red-500 hover:bg-red-600 text-white px-2.5 py-1.5 rounded-lg text-xs">
                                        🗑️
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">Aucun produit trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </div>
    </main>

    <!-- Modal Modifier -->
    <div id="editModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-xl">
            <div class="flex justify-between items-center border-b pb-3 mb-4">
                <h3 class="text-lg font-bold text-slate-800">📦 Modifier le produit</h3>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nom du produit *</label>
                    <input type="text" name="name" id="edit_name" required class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Prix (DH) *</label>
                        <input type="number" step="0.01" name="price" id="edit_price" required class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Stock *</label>
                        <input type="number" name="stock" id="edit_stock" required class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catégorie</label>
                    <select name="category_id" id="edit_category" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <option value="">-- Choisir une catégorie --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Changer l'image</label>
                    <input type="file" name="image" class="w-full text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Description</label>
                    <textarea name="description" id="edit_description" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-sm border rounded-lg hover:bg-slate-50">Annuler</button>
                    <button type="submit" class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">💾 Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Supprimer -->
    <div id="deleteModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl max-w-sm w-full p-6 text-center shadow-xl">
            <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center mx-auto mb-3 text-xl">!</div>
            <h3 class="text-lg font-bold text-slate-800 mb-1">Supprimer ce produit ?</h3>
            <p class="text-xs text-slate-500 mb-5">Cette action est irréversible !</p>
            <form id="deleteForm" method="POST" class="flex justify-center gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 text-sm border rounded-lg hover:bg-slate-50">Annuler</button>
                <button type="submit" class="px-4 py-2 text-sm bg-red-500 text-white rounded-lg hover:bg-red-600">🗑️ Supprimer</button>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(product) {
            document.getElementById('editForm').action = '/products/' + product.id;
            document.getElementById('edit_name').value = product.name;
            document.getElementById('edit_price').value = product.price;
            document.getElementById('edit_stock').value = product.stock;
            document.getElementById('edit_category').value = product.category_id ?? '';
            document.getElementById('edit_description').value = product.description ?? '';
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
        }
        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editModal').classList.remove('flex');
        }
        function openDeleteModal(id) {
            document.getElementById('deleteForm').action = '/products/' + id;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
        }
    </script>
</body>
</html>