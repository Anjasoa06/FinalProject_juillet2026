<!DOCTYPE html>
<html>
<head>
    <title>Opérateur - Gains</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/operateur/dashboard"><i class="fas fa-arrow-left me-2"></i>Retour</a>
            <span class="navbar-text text-white">Gestion des Gains</span>
            <a href="/operateur/logout" class="btn btn-danger btn-sm">Déconnexion</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5><i class="fas fa-coins me-2"></i>Total des gains</h5>
                        <h2><?= number_format($total_gains ?? 0, 0, ',', ' ') ?> AR</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5><i class="fas fa-exchange-alt me-2"></i>Total transactions</h5>
                        <h2><?= $total_transactions ?? 0 ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5><i class="fas fa-calendar me-2"></i>Moyenne/jour</h5>
                        <h2><?= isset($total_gains) && isset($gains_journaliers) ? number_format($total_gains / (count($gains_journaliers) ?: 1), 0, ',', ' ') : 0 ?> AR</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-pie me-2"></i>Gains par type d'opération</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Nombre</th>
                                        <th>Total frais</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($gains)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">Aucune donnée</td>
                                    </tr>
                                    <?php else: ?>
                                    <?php foreach($gains as $g): ?>
                                    <tr>
                                        <td><span class="badge bg-<?= $g['code'] == 'DEPOT' ? 'primary' : ($g['code'] == 'RETRAIT' ? 'warning' : 'info') ?>">
                                            <?= $g['libelle'] ?? $g['code'] ?>
                                        </span></td>
                                        <td><?= $g['nombre'] ?></td>
                                        <td><strong><?= number_format($g['total_frais'], 0, ',', ' ') ?> AR</strong></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-line me-2"></i>Gains journaliers (30 derniers jours)</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Nombre</th>
                                        <th>Gains</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($gains_journaliers)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">Aucune donnée</td>
                                    </tr>
                                    <?php else: ?>
                                    <?php foreach($gains_journaliers as $g): ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($g['date'])) ?></td>
                                        <td><?= $g['nombre'] ?></td>
                                        <td><strong><?= number_format($g['total_frais'], 0, ',', ' ') ?> AR</strong></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>