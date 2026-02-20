<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide - Où modifier les assurances</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h1 class="mb-4"><i class="fas fa-shield-alt text-primary me-2"></i>Où modifier les assurances</h1>
        
        <div class="alert alert-info">
            <h4><i class="fas fa-info-circle me-2"></i>Instructions étape par étape</h4>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Étape 1 : Accéder au formulaire du voyage</h5>
                    </div>
                    <div class="card-body">
                        <p>Allez dans l'administration et cliquez sur "Modifier" pour le voyage souhaité :</p>
                        <a href="http://localhost/copineenvoyage_vf/admin/trips" target="_blank" class="btn btn-outline-primary">
                            <i class="fas fa-list me-2"></i>Liste des voyages
                        </a>
                        <p class="mt-2">Ou accédez directement à l'Escapade mauricienne :</p>
                        <a href="http://localhost/copineenvoyage_vf/admin/trip-form?id=73" target="_blank" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>Modifier l'Escapade mauricienne
                        </a>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Étape 2 : Descendre dans la page</h5>
                    </div>
                    <div class="card-body">
                        <p>Dans le formulaire, descendez jusqu'à trouver la section :</p>
                        <div class="border rounded p-3 bg-light">
                            <h6 class="text-primary"><i class="fas fa-shield-alt me-2"></i>Assurances disponibles pour ce voyage</h6>
                            <p class="mb-0">Cette section se trouve généralement après les informations générales et avant l'assurance individuelle.</p>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">Étape 3 : Modifier les assurances</h5>
                    </div>
                    <div class="card-body">
                        <p>Dans cette section, vous pouvez :</p>
                        <ul>
                            <li><strong>Modifier</strong> les informations des assurances existantes (nom, prix, description)</li>
                            <li><strong>Ajouter</strong> une nouvelle assurance avec le bouton "Ajouter une assurance"</li>
                            <li><strong>Supprimer</strong> une assurance avec le bouton ❌</li>
                        </ul>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Si vous ne voyez pas cette section :</strong> Les assurances pourraient être masquées ou le voyage n'en a pas encore.
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fas fa-map-marked-alt me-2"></i>Repères visuels</h6>
                    </div>
                    <div class="card-body">
                        <h6>📍 À quoi ressemble la section :</h6>
                        <div class="border rounded p-2 mb-3 bg-light">
                            <small class="d-block text-muted mb-1">Carte avec ce titre :</small>
                            <strong>"Assurances disponibles pour ce voyage"</strong>
                        </div>
                        
                        <h6>🔘 Bouton important :</h6>
                        <div class="border rounded p-2 mb-3 bg-light">
                            <small class="d-block text-muted mb-1">Bouton bleu :</small>
                            <span class="badge bg-primary">Ajouter une assurance</span>
                        </div>
                        
                        <h6>📝 Champs modifiables :</h6>
                        <ul class="small">
                            <li>Nom de l'assurance</li>
                            <li>Prix (€)</li>
                            <li>Description</li>
                            <li>Caractéristiques</li>
                            <li>URL du logo</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">🚨 Si vous ne trouvez toujours pas</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Option 1 : Vérifier la console</h6>
                        <p>Ouvrez les DevTools (F12) et vérifiez s'il y a des erreurs PHP.</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Option 2 : Recharger la page</h6>
                        <p>Parfois un simple rechargement (Ctrl+F5) résout le problème.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="http://localhost/copineenvoyage_vf/admin/trip-form?id=73" target="_blank" class="btn btn-success btn-lg">
                <i class="fas fa-external-link-alt me-2"></i>Aller directement au formulaire
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
