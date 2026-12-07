<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { display: flex; min-height: 100vh; background: #f4f6fb; color: #1e293b; }

        .sidebar {
            width: 230px;
            background: #1e293b;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 14px;
        }
        .brand { font-size: 20px; font-weight: bold; padding: 8px 10px 24px; }
        .nav-link {
            display: block;
            padding: 10px 12px;
            margin-bottom: 6px;
            border-radius: 8px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
        }
        .nav-link.active, .nav-link:hover { background: #3b82f6; color: #fff; }
        .logout-btn {
            width: 100%;
            padding: 10px 12px;
            border: 0;
            border-radius: 8px;
            background: rgba(255,255,255,0.08);
            color: #f8fafc;
            text-align: left;
            cursor: pointer;
            font-size: 14px;
        }

        .main { flex: 1; padding: 28px; }
        .subtitle { color: #64748b; font-size: 14px; margin-top: 4px; margin-bottom: 22px; }
        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
        .card { padding: 18px; border-radius: 10px; background: #fff; }
        .card-blue { background: #e0f2fe; }
        .card-green { background: #dcfce7; }
        .card-revenue {
    background: #f3e8ff;
}
        .card-purple { background: #f3e8ff; }
        .card-num { font-size: 26px; font-weight: bold; margin-top: 6px; }
        .card-label { font-size: 13px; color: #475569; }
        .orders-box {
    background: white;
    padding: 18px;
    border-radius: 12px;
    margin-top: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.orders-box h3 {
    font-size: 16px;
    margin-bottom: 15px;
    color: #1e293b;
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.orders-table th,
.orders-table td {
    padding: 12px 8px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.orders-table th {
    background: #f1f5f9;
    color: #475569;
}

.status {
    padding: 4px 8px;
    border-radius: 10px;
    font-size: 11px;
}

.livree {
    background: #dcfce7;
    color: green;
}

.encours {
    background: #dbeafe;
    color: blue;
}

.attente {
    background: #ffedd5;
    color: #c2410c;
}
    </style>
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="brand">Maison Elegance</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link active">Dashboard</a>
            <a href="{{ route('products.index') }}" class="nav-link">Produits</a>

<a href="{{ route('products.create') }}" class="nav-link">
    + Ajouter un produit
</a>
<a href="{{ route('products.manage') }}" class="nav-link">
   + Gérer les produits
</a>
            <a href="#" class="nav-link">Catégories</a>
            <a href="#" class="nav-link">Commandes</a>
            <a href="#" class="nav-link">Utilisateurs</a>
            <a href="#" class="nav-link">Utilisateurs</a>

<a href="{{ route('admin.users.create') }}" class="nav-link">
    + Ajouter un utilisateur
</a>

<a href="{{ route('admin.users.index') }}" class="nav-link">
      + Gérer les utilisateurs
</a>
            <a href="#" class="nav-link">Paramètres</a>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Déconnexion</button>
        </form>
    </aside>

    <main class="main">
        <h1>Dashboard</h1>
        <p class="subtitle">Bonjour Admin, bienvenue sur votre espace d'administration !</p>

        <div class="cards">
            <div class="card card-blue">
                <div style="display:flex; align-items:center; gap:15px;">
    <svg width="40" height="40" viewBox="0 0 24 24"
         fill="none" stroke="#3478f6" stroke-width="2">
        <path d="M1 1h4l2.5 13h12L22 6H6"/>
        <circle cx="9" cy="21" r="1"/>
        <circle cx="19" cy="21" r="1"/>
    </svg>

    <div>
        <div class="card-num">120</div>
        <div class="card-label">Commandes</div>
    </div>
</div>
            
            </div>
            <div class="card card-green">
          <div style="display:flex; align-items:center; gap:15px;">

    <svg width="40" height="40" viewBox="0 0 24 24"
         fill="none" stroke="#16a36a" stroke-width="2">
        <path d="M12 2 3 7l9 5 9-5-9-5Z"/>
        <path d="M3 7v10l9 5 9-5V7"/>
        <path d="M12 12v10"/>
    </svg>

    <div>
        <div class="card-num">250</div>
        <div class="card-label">Produits</div>
    </div>

</div>      
            </div>
<div class="card card-revenue">

    <div style="display:flex; align-items:center; gap:15px;">

        <svg width="40" height="40" viewBox="0 0 24 24"
             fill="none" stroke="#8050db" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 6v12"/>
            <path d="M16 9H10a2 2 0 0 0 0 4h4a2 2 0 0 1 0 4H8"/>
        </svg>

        <div>
            <div class="card-num">32750 DH</div>
            <div class="card-label">Revenus</div>
        </div>

    </div>

</div>







            <div class="card card-purple">
              <div style="display:flex; align-items:center; gap:15px;">

    <svg width="40" height="40" viewBox="0 0 24 24"
         fill="none" stroke="#8050db" stroke-width="2"
         stroke-linecap="round">
        <circle cx="9" cy="8" r="4"/>
        <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
        <path d="M16 4a4 4 0 0 1 0 8"/>
        <path d="M19 14a6 6 0 0 1 3 5v2"/>
    </svg>

    <div>
        <div class="card-num">45</div>
        <div class="card-label">Utilisateurs</div>
    </div>

</div>  
            </div>
        </div>
        <div class="orders-box">

    <h3>Dernières commandes</h3>

    <table class="orders-table">

        <thead>
            <tr>
                <th>#Commande</th>
                <th>Client</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>#1048</td>
                <td>Sara El Amrani</td>
                <td>499 DH</td>
                <td><span class="status livree">Livrée</span></td>
                <td>03/12/2026</td>
            </tr>

            <tr>
                <td>#1047</td>
                <td>Ahmed Khalid</td>
                <td>299 DH</td>
                <td><span class="status encours">En cours</span></td>
                <td>03/12/2026</td>
            </tr>

            <tr>
                <td>#1046</td>
                <td>Fatima Zahra</td>
                <td>749 DH</td>
                <td><span class="status attente">En attente</span></td>
                <td>02/12/2026</td>
            </tr>
        </tbody>

    </table>

</div>
    </main>
</body>
</html>