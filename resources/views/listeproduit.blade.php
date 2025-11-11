<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Produits | Article_App</title>
    @vite(['resources/css/app.css'])
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #6366f1;
            --secondary: #f9fafb;
            --danger: #ef4444;
            --success: #10b981;
            --warning: #f59e0b;
            --gray: #6b7280;
            --light-gray: #e5e7eb;
            --white: #ffffff;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: var(--secondary);
            margin: 0;
            padding: 0;
        }
        
        header {
            background-color: var(--white);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        main {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        section {
            background-color: var(--white);
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            overflow-x: auto;
        }
        
        h2 {
            color: var(--primary);
            margin-top: 0;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        thead {
            background-color: var(--primary);
            color: var(--white);
        }
        
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
            text-align: center
        }
        
        th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.875rem;
            letter-spacing: 0.05em;
            text-align: center;
        }
        
        tr:hover {
            background-color: #6b7280;
        }
        
        .action-cell {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            text-align: center
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.875rem;
            color: white;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-detail {
            background-color: var(--success);
        }
        
        .btn-edit {
            background-color: var(--primary);
        }
        
        .btn-delete {
            background-color: var(--danger);
        }
        
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        
        footer {
            background-color: #111827;
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }
        .option{
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .option a{
            font-size: 20px;
            padding: 10px;
            background-color: #4f46e5;
            color: white;
            border-radius: 10px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            main {
                margin: 1rem;
                padding: 0;
            }
            
            section {
                padding: 1rem;
            }
            
            table {
                display: block;
            }
            
            thead {
                display: none;
            }
            
            tr {
                display: block;
                margin-bottom: 1rem;
                border: 1px solid var(--light-gray);
                border-radius: 0.375rem;
            }
            
            td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.75rem;
                border-bottom: 1px solid var(--light-gray);
            }
            
            td::before {
                content: attr(data-label);
                font-weight: 600;
                margin-right: 1rem;
                color: var(--gray);
            }
            
            .action-cell {
                justify-content: flex-end;
            }
        }
    </style>
</head>
<body>
    <header>
        <!-- Navbar peut être ajoutée ici -->
    </header>

    <main>
        <section>
            <div class="option">
                <h2>Liste des produits</h2>
                <a href="{{ route('produit.store') }}">Ajouter un Produit</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Nom du produit</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produits as $produit)
                        <tr>
                            <td data-label="Nom">{{ $produit->nom }}</td>
                            <td data-label="Prix">{{ $produit->prix }} €</td>
                            <td data-label="Quantité">{{ $produit->quantite }}</td>
                            <td data-label="Description">{{ Str::limit($produit->description, 50) }}</td>
                            <td class="action-cell">
                                <a href="{{ route('produit.show', $produit->id) }}" class="btn btn-detail">Détails</a>
                                <a href="{{ route('produit.edit', $produit->id) }}" class="btn btn-edit">Modifier</a>
                                <form action="{{ route('produit.destroy', $produit->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>© {{ date('Y') }} Article_App. Tous droits réservés.</p>
    </footer>
</body>
</html>