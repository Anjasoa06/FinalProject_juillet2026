<!DOCTYPE html>
<html>
<head>
    <title>Opérateur - Commissions</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/operateur/dashboard"><i class="fas fa-arrow-left me-2"></i>Retour</a>
            <span class="navbar-text text-white">Gestion des Commissions Inter-opérateurs</span>
            <a href="/operateur/logout" class="btn btn-danger btn-sm">Déconnexion</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            Cette page configure le pourcentage additionnel appliqué aux transferts vers les autres opérateurs détectés par leurs préfixes.
        </div>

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
                <h5><i class="fas fa-plus-circle me-2"></i>Ajouter une commission</h5>
            </div>
            <div class="card-body">
                <form action="/operateur/commissions/store" method="post" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-md-3">
                        <select name="operateur_source_id" class="form-select" required>
                            <option value="">Opérateur source</option>
                            <?php foreach($operateurs as $o): ?>
                                <option value="<?= $o['id'] ?>"><?= $o['nom'] ?> (<?= $o['code'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="operateur_destination_id" class="form-select" required>
                            <option value="">Opérateur destination</option>
                            <?php foreach($operateurs as $o): ?>
                                <option value="<?= $o['id'] ?>"><?= $o['nom'] ?> (<?= $o['code'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="pourcentage" class="form-control" placeholder="Taux %" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="frais_fixe" class="form-control" placeholder="Frais fixe" value="0">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100"><i class="fas fa-save me-1"></i>Ajouter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-secondary text-white">
                <h5><i class="fas fa-table me-2"></i>Liste des commissions</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Source</th>
                                <th>Destination</th>
                                <th>Taux (%)</th>
                                <th>Frais fixe</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($commissions)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                    Aucune commission
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach($commissions as $c): ?>
                            <tr>
                                <td><?= $c['id'] ?></td>
                                <td><span class="badge bg-info"><?= $c['source_code'] ?? $c['source_nom'] ?></span></td>
                                <td><span class="badge bg-warning text-dark"><?= $c['dest_code'] ?? $c['dest_nom'] ?></span></td>
                                <td><strong><?= $c['pourcentage'] ?>%</strong></td>
                                <td><?= number_format($c['frais_fixe'], 0, ',', ' ') ?> AR</td>
                                <td>
                                    <span class="badge bg-<?= $c['actif'] ? 'success' : 'danger' ?>">
                                        <i class="fas fa-<?= $c['actif'] ? 'check-circle' : 'times-circle' ?> me-1"></i>
                                        <?= $c['actif'] ? 'Actif' : 'Inactif' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/operateur/commissions/toggle/<?= $c['id'] ?>" 
                                       class="btn btn-<?= $c['actif'] ? 'warning' : 'success' ?> btn-sm"
                                       title="<?= $c['actif'] ? 'Désactiver' : 'Activer' ?>">
                                        <i class="fas fa-<?= $c['actif'] ? 'ban' : 'check' ?>"></i>
                                    </a>
                                    <a href="/operateur/commissions/delete/<?= $c['id'] ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Supprimer cette commission ?')"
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