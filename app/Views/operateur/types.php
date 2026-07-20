<!DOCTYPE html>
<html>
<head>
    <title>Opérateur - Types d'opérations</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/operateur/dashboard"><i class="fas fa-arrow-left me-2"></i>Retour</a>
            <span class="navbar-text text-white">Gestion des Types d'opérations</span>
            <a href="/operateur/logout" class="btn btn-danger btn-sm">Déconnexion</a>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-plus-circle me-2"></i>Ajouter un type d'opération</h5>
            </div>
            <div class="card-body">
                <form action="/operateur/types/store" method="post" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-md-3">
                        <input type="text" name="code" class="form-control" placeholder="Code (ex: DEPOT)" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="libelle" class="form-control" placeholder="Libellé (ex: Dépôt)" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="description" class="form-control" placeholder="Description (optionnel)">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5><i class="fas fa-list me-2"></i>Liste des types d'opérations</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Code</th>
                                <th>Libellé</th>
                                <th>Description</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($types)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                    Aucun type d'opération
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach($types as $t): ?>
                            <tr>
                                <td><?= $t['id'] ?></td>
                                <td><span class="badge bg-primary"><?= $t['code'] ?></span></td>
                                <td><strong><?= $t['libelle'] ?></strong></td>
                                <td><?= $t['description'] ?? '-' ?></td>
                                <td>
                                    <span class="badge bg-<?= $t['actif'] ? 'success' : 'danger' ?>">
                                        <?= $t['actif'] ? 'Actif' : 'Inactif' ?>
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $t['id'] ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="/operateur/types/delete/<?= $t['id'] ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Supprimer ce type ?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- Modal d'édition -->
                            <div class="modal fade" id="editModal<?= $t['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="/operateur/types/update/<?= $t['id'] ?>" method="post">
                                            <?= csrf_field() ?>
                                            <div class="modal-header">
                                                <h5 class="modal-title">Modifier le type</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label>Libellé</label>
                                                    <input type="text" name="libelle" class="form-control" value="<?= $t['libelle'] ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label>Description</label>
                                                    <input type="text" name="description" class="form-control" value="<?= $t['description'] ?? '' ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <div class="form-check">
                                                        <input type="checkbox" name="actif" class="form-check-input" <?= $t['actif'] ? 'checked' : '' ?>>
                                                        <label class="form-check-label">Actif</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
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