<!DOCTYPE html>
<html>
<head>
    <title>Opérateur - Gestion des Opérateurs</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/operateur/dashboard"><i class="fas fa-arrow-left me-2"></i>Retour</a>
            <span class="navbar-text text-white">Gestion des Opérateurs</span>
            <a href="/operateur/logout" class="btn btn-danger btn-sm">Déconnexion</a>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><i class="fas fa-plus-circle me-2"></i>Ajouter un opérateur</h5>
            </div>
            <div class="card-body">
                <form action="/operateur/operateurs/store" method="post" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-md-4">
                        <input type="text" name="nom" class="form-control" placeholder="Nom de l'opérateur" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="code" class="form-control" placeholder="Code (ex: OM)" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="description" class="form-control" placeholder="Description (optionnel)">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100"><i class="fas fa-save me-1"></i>Ajouter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-secondary text-white">
                <h5><i class="fas fa-list me-2"></i>Liste des opérateurs</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Code</th>
                                <th>Description</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($operateurs)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                    Aucun opérateur
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach($operateurs as $o): ?>
                            <tr>
                                <td><?= $o['id'] ?></td>
                                <td><strong><?= $o['nom'] ?></strong></td>
                                <td><span class="badge bg-primary"><?= $o['code'] ?></span></td>
                                <td><?= $o['description'] ?? '-' ?></td>
                                <td>
                                    <span class="badge bg-<?= $o['actif'] ? 'success' : 'danger' ?>">
                                        <i class="fas fa-<?= $o['actif'] ? 'check-circle' : 'times-circle' ?> me-1"></i>
                                        <?= $o['actif'] ? 'Actif' : 'Inactif' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/operateur/operateurs/toggle/<?= $o['id'] ?>" 
                                       class="btn btn-<?= $o['actif'] ? 'warning' : 'success' ?> btn-sm"
                                       title="<?= $o['actif'] ? 'Désactiver' : 'Activer' ?>">
                                        <i class="fas fa-<?= $o['actif'] ? 'ban' : 'check' ?>"></i>
                                    </a>
                                    <a href="/operateur/operateurs/delete/<?= $o['id'] ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Supprimer cet opérateur ?')"
                                       title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>