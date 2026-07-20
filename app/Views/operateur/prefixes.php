<!DOCTYPE html>
<html>
<head>
    <title>Opérateur - Préfixes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/operateur/dashboard"><i class="fas fa-arrow-left me-2"></i>Retour</a>
            <span class="navbar-text text-white">Gestion des Préfixes Multi-opérateurs</span>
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
                <h5><i class="fas fa-plus-circle me-2"></i>Ajouter un préfixe</h5>
            </div>
            <div class="card-body">
                <form action="/operateur/prefixes/store" method="post" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-md-3">
                        <input type="text" name="prefixe" class="form-control" placeholder="034" maxlength="3" required>
                    </div>
                    <div class="col-md-5">
                        <select name="operateur_id" class="form-select" required>
                            <option value="">Sélectionner un opérateur</option>
                            <?php foreach($operateurs as $o): ?>
                                <option value="<?= $o['id'] ?>"><?= $o['nom'] ?> (<?= $o['code'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100"><i class="fas fa-save me-1"></i>Ajouter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-secondary text-white">
                <h5><i class="fas fa-list me-2"></i>Liste des préfixes</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Préfixe</th>
                                <th>Opérateur</th>
                                <th>Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($prefixes)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                    Aucun préfixe
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach($prefixes as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td><strong><?= $p['prefixe'] ?></strong></td>
                                <td>
                                    <?php if($p['operateur_nom']): ?>
                                        <span class="badge bg-info"><?= $p['operateur_nom'] ?> (<?= $p['operateur_code'] ?>)</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Non assigné</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($p['is_other_operator']): ?>
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-external-link-alt me-1"></i>Autre opérateur
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-home me-1"></i>Principal
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="/operateur/prefixes/delete/<?= $p['id'] ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Supprimer ce préfixe ?')"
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