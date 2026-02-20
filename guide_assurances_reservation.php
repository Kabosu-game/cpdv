<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide - Modifier les assurances de réservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h1 class="mb-4"><i class="fas fa-shield-alt text-primary me-2"></i>Modifier les assurances de réservation</h1>
        
        <div class="alert alert-success">
            <h4><i class="fas fa-check-circle me-2"></i>Les assurances que vous voyez sont modifiables !</h4>
            <p class="mb-0">Les options "Sans assurance", "Mutuaide Assistance", "AXA Assistance" et "Assurance Basique" sont gérées depuis l'administration.</p>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">🎯 Où modifier ces assurances</h5>
                    </div>
                    <div class="card-body">
                        <h6>Les assurances que vous voyez dans la page de réservation :</h6>
                        <div class="border rounded p-3 mb-3 bg-light">
                            <ul class="mb-0">
                                <li>✅ <strong>"Sans assurance"</strong> - Option par défaut (gratuite)</li>
                                <li>✅ <strong>"Mutuaide Assistance"</strong> - 89,00€</li>
                                <li>✅ <strong>"AXA Assistance"</strong> - 125,00€</li>
                                <li>✅ <strong>"Assurance Basique"</strong> - Gratuit</li>
                            </ul>
                        </div>
                        
                        <p><strong>📍 Ces assurances se modifient dans l'administration des voyages :</strong></p>
                        <ol>
                            <li>Allez dans l'administration</li>
                            <li>Cliquez sur "Voyages" dans le menu</li>
                            <li>Modifiez le voyage "Escapade mauricienne"</li>
                            <li>Descendez jusqu'à la section "Assurances disponibles pour ce voyage"</li>
                        </ol>
                        
                        <a href="http://localhost/copineenvoyage_vf/admin/trip-form?id=73" target="_blank" class="btn btn-primary btn-lg">
                            <i class="fas fa-edit me-2"></i>Modifier les assurances maintenant
                        </a>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">🔧 Ce que vous pouvez modifier</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="fas fa-edit text-primary me-2"></i>Informations modifiables</h6>
                                <ul>
                                    <li><strong>Nom</strong> de l'assurance</li>
                                    <li><strong>Prix</strong> (gratuit ou payant)</li>
                                    <li><strong>Description</strong> détaillée</li>
                                    <li><strong>Caractéristiques</strong> (liste)</li>
                                    <li><strong>Logo</strong> (URL optionnelle)</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-plus-circle text-success me-2"></i>Actions possibles</h6>
                                <ul>
                                    <li>✏️ <strong>Modifier</strong> une assurance existante</li>
                                    <li>➕ <strong>Ajouter</strong> une nouvelle assurance</li>
                                    <li>❌ <strong>Supprimer</strong> une assurance</li>
                                    <li>🔄 <strong>Réorganiser</strong> l'ordre</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">📋 Exemple de modification</h5>
                    </div>
                    <div class="card-body">
                        <h6>Changer "AXA Assistance" (125,00€) :</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="border rounded p-3 bg-light">
                                    <strong>Actuellement :</strong>
                                    <ul class="small mb-0">
                                        <li>Nom: AXA Assistance</li>
                                        <li>Prix: 125,00€</li>
                                        <li>Description: Protection voyage premium</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded p-3 bg-success bg-opacity-10">
                                    <strong>Après modification :</strong>
                                    <ul class="small mb-0">
                                        <li>Nom: AXA Premium Plus</li>
                                        <li>Prix: 150,00€</li>
                                        <li>Description: Protection maximale</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <p class="mt-3 text-muted">Les modifications apparaissent immédiatement dans la page de réservation !</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header bg-dark text-white">
                        <h6 class="mb-0"><i class="fas fa-rocket me-2"></i>Accès rapide</h6>
                    </div>
                    <div class="card-body">
                        <h6>🚀 Liens directs</h6>
                        <div class="d-grid gap-2">
                            <a href="http://localhost/copineenvoyage_vf/admin/trip-form?id=73" target="_blank" class="btn btn-primary">
                                <i class="fas fa-edit me-2"></i>Modifier assurances
                            </a>
                            <a href="http://localhost/copineenvoyage_vf/destination?slug=escapade-mauricienne" target="_blank" class="btn btn-outline-success">
                                <i class="fas fa-eye me-2"></i>Voir la page publique
                            </a>
                            <a href="http://localhost/copineenvoyage_vf/reservation?trip=73" target="_blank" class="btn btn-outline-info">
                                <i class="fas fa-shopping-cart me-2"></i>Voir la réservation
                            </a>
                        </div>
                        
                        <hr class="my-3">
                        
                        <h6>📝 À retenir</h6>
                        <ul class="small">
                            <li>L'option "Sans assurance" est automatique</li>
                            <li>Vous pouvez créer des assurances gratuites</li>
                            <li>Le prix s'affiche automatiquement</li>
                            <li>Les changements sont instantanés</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="alert alert-info">
            <h5><i class="fas fa-lightbulb me-2"></i>Astuce</h5>
            <p>Vous pouvez créer une assurance "Premium" avec un prix plus élevé pour les clients qui veulent une couverture maximale. Ou une assurance "Économique" pour les budgets serrés.</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
