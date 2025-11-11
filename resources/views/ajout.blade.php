<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Article_App - Ajouter un produit</title>
    @vite(['resources/css/app.css'])
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #6366f1;
            --secondary: #f9fafb;
            --danger: #ef4444;
            --success: #10b981;
            --gray: #6b7280;
            --light-gray: #e5e7eb;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9fafb;
            margin: 0;
            padding: 0;
        }
        
        header {
            background-color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        main {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        
        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .alert-danger {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        
        .alert-danger ul {
            margin: 0.5rem 0 0 0;
            padding-left: 1.5rem;
        }
        
        section {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 8px 10px -1px rgba(0, 0, 0, 0.5);
            padding: 2rem;
        }
        
        h1 {
            color: var(--primary);
            margin-top: 0;
            font-size: 1.8rem;
            font-weight: 600;
        }
        
        form {
            display: grid;
            gap: 1.5rem;
            
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #111827;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 0.75rem;
            border: 3px solid var(--light-gray);
            border-radius: 0.375rem;
            font-size: 1rem;
            transition: border-color 0.2s;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }
        
        button {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.375rem;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.2s;
            width: fit-content;
        }
        
        button:hover {
            background-color: var(--primary-light);
        }

        .option{
            display: flex;
            justify-content: space-between; 
            align-items: center;
        }
        .option a{
            padding: 10px;
            width: 100px;
            background-color: var(--gray);
            border-radius: 5px;
            color: white;
            font-weight: bold;
            text-align: center;

        }
        
        footer {
            background-color: #111827;
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }
        
        @media (max-width: 640px) {
            main {
                margin: 1rem;
                padding: 0;
            }
            
            section {
                padding: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <header>
        <!-- Vous pouvez ajouter une navbar ici plus tard -->
    </header>

    <main>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Erreurs :</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section>
            <h1>Ajouter un nouveau produit</h1>
            <form action="{{ route('produit.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div>
                    <label for="image">Image du produit</label>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>

                <div>
                    <label for="nom">Nom du produit</label>
                    <input type="text" id="nom" name="nom" placeholder="Nom du produit">
                </div>

                <div>
                    <label for="prix">Prix du produit</label>
                    <input type="number" id="prix" name="prix" placeholder="Prix en €">
                </div>

                <div>
                    <label for="quantite">Quantité du produit</label>
                    <input type="number" id="quantite" name="quantite" placeholder="Quantité disponible">
                </div>

                <div>
                    <label for="description">Description</label>
                    <input type="text" id="description" name="description" placeholder="Description du produit">
                </div>

                <div class="option">
                    <button type="submit">Ajouter le produit</button>
                    <a href="{{ route('produit.index') }}">Retour</a>
                </div>

            </form>
        </section>
    </main>

    <footer>
        <p>© 2023 Article_App. Tous droits réservés.</p>
    </footer>
</body>
</html>