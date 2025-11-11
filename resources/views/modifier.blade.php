<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Produit | Article_App</title>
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
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        section {
            background-color: var(--white);
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }
        
        h1 {
            color: var(--primary);
            margin-top: 0;
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #111827;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--light-gray);
            border-radius: 0.375rem;
            font-size: 1rem;
            transition: border-color 0.2s;
        }
        
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }
        
        .image-preview {
            margin-top: 1rem;
            max-width: 200px;
            border-radius: 0.375rem;
            border: 1px dashed var(--gray);
            display: block;
        }
        
        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.375rem;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-secondary {
            background-color: var(--gray);
            color: white;
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: white;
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
        
        /* Responsive */
        @media (max-width: 640px) {
            main {
                margin: 1rem;
                padding: 0;
            }
            
            section {
                padding: 1.5rem;
            }
            
            .btn-group {
                flex-direction: column;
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
            <h1>Modifier le Produit</h1>
            
            @if ($errors->any())
                <div class="alert alert-danger" style="background-color: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                    <strong>Erreurs :</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('produit.update', $produit->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nom">Nom du produit</label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom', $produit->nom) }}" required>
                </div>

                <div class="form-group">
                    <label for="prix">Prix du produit</label>
                    <input type="number" id="prix" name="prix" step="0.01" value="{{ old('prix', $produit->prix) }}" required>
                </div>

                <div class="form-group">
                    <label for="quantite">Quantité</label>
                    <input type="number" id="quantite" name="quantite" value="{{ old('quantite', $produit->quantite) }}" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required>{{ old('description', $produit->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="image">Image du produit</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    @if($produit->image)
                        <p class="current-image" style="margin-top: 0.5rem; color: var(--gray);">Image actuelle :</p>
                        <img src="{{ asset('storage/' . $produit->image) }}" alt="Image actuelle" class="image-preview">
                    @endif
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="{{ route('produit.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <p>© {{ date('Y') }} Article_App. Tous droits réservés.</p>
    </footer>

    <script>
        // Prévisualisation de l'image sélectionnée
        document.getElementById('image').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const preview = document.querySelector('.image-preview');
                const file = e.target.files[0];
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    if (!preview) {
                        const currentImage = document.querySelector('.current-image');
                        const newPreview = document.createElement('img');
                        newPreview.className = 'image-preview';
                        currentImage.after(newPreview);
                        newPreview.src = e.target.result;
                    } else {
                        preview.src = e.target.result;
                    }
                }
                
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>