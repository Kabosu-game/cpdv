<?php
$pageTitle = 'Discussions - ' . htmlspecialchars($trip['title']);
$pageDescription = 'Discutez avec vos futures copines de voyage';
$currentPage = 'discussions';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Discussions</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Accueil</a></li>
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/destination?slug=<?= htmlspecialchars($trip['slug']) ?>"><?= htmlspecialchars($trip['title']) ?></a></li>
            <li class="breadcrumb-item active text-white">Discussions</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Discussions Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <!-- Informations du voyage -->
                <div class="bg-white rounded shadow-sm p-4 mb-4">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <img src="<?= APP_URL ?>/<?= htmlspecialchars($trip['image_url'] ?? 'img/blog-1.jpg') ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($trip['title']) ?>">
                        </div>
                        <div class="col-md-9">
                            <h4 class="mb-2"><?= htmlspecialchars($trip['title']) ?></h4>
                            <p class="mb-1"><i class="fa fa-map-marker-alt text-primary me-2"></i><?= htmlspecialchars($trip['destination']) ?></p>
                            <?php if ($departure): ?>
                                <p class="mb-0"><i class="fa fa-calendar text-primary me-2"></i>Départ le <?= date('d/m/Y', strtotime($departure['departure_date'])) ?></p>
                            <?php else: ?>
                                <p class="mb-0"><i class="fa fa-info-circle text-primary me-2"></i>Discussion générale sur ce voyage</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Messages -->
                <div class="bg-white rounded shadow-sm p-4 mb-4" style="max-height: 600px; overflow-y: auto;">
                    <h5 class="mb-4">Messages des copines</h5>
                    
                    <?php if (empty($messages)): ?>
                        <div class="text-center py-5">
                            <i class="fa fa-comments fa-4x text-muted mb-3"></i>
                            <p class="text-muted">Aucun message pour le moment. Soyez la première à écrire !</p>
                        </div>
                    <?php else: ?>
                        <div class="messages-list">
                            <?php foreach ($messages as $message): ?>
                                <div class="message-item mb-4 pb-4 border-bottom <?= ($message['user_id'] == $user['id']) ? 'text-end' : '' ?>">
                                    <div class="d-flex <?= ($message['user_id'] == $user['id']) ? 'flex-row-reverse' : '' ?> align-items-start">
                                        <div class="message-avatar me-3">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                <?php if (!empty($message['avatar'])): ?>
                                                    <img src="<?= APP_URL ?>/uploads/avatars/<?= htmlspecialchars($message['avatar']) ?>" alt="Avatar" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                                                <?php else: ?>
                                                    <i class="fa fa-user"></i>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="message-content flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <strong><?= htmlspecialchars($message['first_name'] . ' ' . $message['last_name']) ?></strong>
                                                <small class="text-muted"><?= date('d/m/Y à H:i', strtotime($message['created_at'])) ?></small>
                                            </div>
                                            <p class="mb-0"><?= nl2br(htmlspecialchars($message['message'])) ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Formulaire pour poster un message -->
                <div class="bg-white rounded shadow-sm p-4">
                    <h5 class="mb-4">Écrire un message</h5>
                    <form method="POST" action="<?= APP_URL ?>/discussions?trip_id=<?= $trip['id'] ?><?= $departure ? '&departure_id=' . $departure['id'] : '' ?>">
                        <div class="mb-3">
                            <textarea name="message" class="form-control" rows="4" placeholder="Écrivez votre message ici..." required></textarea>
                            <small class="text-muted">Partagez vos questions, vos attentes ou organisez-vous avec vos futures copines de voyage !</small>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill px-5">
                            <i class="fa fa-paper-plane me-2"></i>Envoyer
                        </button>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="bg-white rounded shadow-sm p-4 sticky-top" style="top: 100px;">
                    <h5 class="mb-4">Informations</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fa fa-info-circle text-primary me-2"></i>
                            <strong>Conseil :</strong> Utilisez cette discussion pour échanger avec vos futures copines de voyage avant le départ.
                        </li>
                        <li class="mb-3">
                            <i class="fa fa-users text-primary me-2"></i>
                            <strong>Communauté :</strong> Toutes les voyageuses inscrites à ce voyage peuvent voir et participer à cette discussion.
                        </li>
                        <li class="mb-3">
                            <i class="fa fa-shield-alt text-primary me-2"></i>
                            <strong>Respect :</strong> Soyez bienveillante et respectueuse dans vos échanges.
                        </li>
                    </ul>
                    <a href="<?= APP_URL ?>/destination?slug=<?= htmlspecialchars($trip['slug']) ?>" class="btn btn-outline-primary w-100 rounded-pill">
                        <i class="fa fa-arrow-left me-2"></i>Retour au voyage
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Discussions End -->

<script>
// Auto-scroll vers le bas des messages
document.addEventListener('DOMContentLoaded', function() {
    const messagesContainer = document.querySelector('.messages-list');
    if (messagesContainer) {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

