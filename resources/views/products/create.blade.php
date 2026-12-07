<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un produit</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f3fa;
            padding: 40px;
            margin: 0;
        }
        .form-box {
            background: #ffffff;
            max-width: 550px;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }
        h2 {
            color: #51418c;
            margin-top: 0;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            font-size: 14px;
            color: #333;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ddd;
            border-radius: 7px;
            box-sizing: border-box;
            font-size: 14px;
        }
        .actions {
            margin-top: 22px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        button {
            padding: 12px 25px;
            background: #6552a3;
            color: #ffffff;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background: #51418c;
        }
        a {
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Ajouter un produit</h2>

    @if ($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:10px 14px; border-radius:7px; margin-bottom:15px; font-size:13px;">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nom du produit</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Prix (DH)</label>
        <input type="number" name="price" step="0.01" value="{{ old('price') }}" required>

        <label>Stock</label>
        <input type="number" name="stock" value="{{ old('stock', 1) }}" required>

        @if(isset($categories))
            <label>Catégorie</label>
            <select name="category_id">
                <option value="">-- Choisir une catégorie --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        @endif

        <label>Image du produit</label>
        <input type="file" name="image" accept="image/*">

        <label>Description</label>
        <textarea name="description" rows="4">{{ old('description') }}</textarea>

        <div class="actions">
            <button type="submit">Enregistrer</button>
            <a href="{{ route('products.index') }}">Annuler</a>
        </div>
    </form>
</div>

</body>
</html>