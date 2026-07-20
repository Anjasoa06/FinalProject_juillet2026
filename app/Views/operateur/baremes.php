<!DOCTYPE html>
<html>
<head>
    <title>Opérateur - Barèmes de frais</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/operateur/dashboard"><i class="fas fa-arrow-left me-2"></i>Retour</a>
            <span class="navbar-text text-white">Gestion des Barèmes de frais</span>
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
                <h5><i class="fas fa-plus-circle me-2"></i>Ajouter un barème</h5>
            </div>
            <div class="card-body">
                <form action="/operateur/baremes/store" method="post" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-md-3">
                        <select name="type_operation_id" class="form-select" required>
                            <option value="">Type d'opération</option>
                            <?php foreach($types as $t): ?>
                            <option value="<?= $t['id'] ?>"><?= $t['libelle'] ?> (<?= $t['code'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="montant_min" class="form-control" placeholder="Min" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="montant_max" class="form-control" placeholder="Max" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="taux_pourcentage" class="form-control" placeholder="Taux %" required>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-success w-100">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5><i class="fas fa-table me-2"></i>Liste des barèmes</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Type</th>
                                <th>Montant min</th>
                                <th>Montant max</th>
                                <th>Taux (%)</th>
                                <th>Frais fixe</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($baremes)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                    Aucun barème
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach($baremes as $b): ?>
                            <tr>
                                <td><?= $b['id'] ?></td>
                                <td><span class="badge bg-info"><?= $b['type_code'] ?? 'N/A' ?></span></td>
                                <td><?= number_format($b['montant_min'], 0, ',', ' ') ?></td>
                                <td><?= number_format($b['montant_max'], 0, ',', ' ') ?></td>
                                <td><?= $b['taux_pourcentage'] ?>%</td>
                                <td><?= number_format($b['frais_fixe'], 0, ',', ' ') ?></td>
                                <td>
                                    <span class="badge bg-<?= $b['actif'] ? 'success' : 'danger' ?>">
                                        <?= $b['actif'] ? 'Actif' : 'Inactif' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/operateur/baremes/delete/<?= $b['id'] ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Supprimer ce barème ?')">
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