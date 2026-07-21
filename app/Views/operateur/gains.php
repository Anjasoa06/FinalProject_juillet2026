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
            <span class="navbar-text text-white">Situation des Gains</span>
            <a href="/operateur/logout" class="btn btn-danger btn-sm">Déconnexion</a>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Filtres -->
        <div class="card">
            <div class="card-body">
                <form method="get" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Période</label>
                        <select name="periode" class="form-select">
                            <option value="jour" <?= $periode == 'jour' ? 'selected' : '' ?>>Aujourd'hui</option>
                            <option value="semaine" <?= $periode == 'semaine' ? 'selected' : '' ?>>Cette semaine</option>
                            <option value="mois" <?= $periode == 'mois' ? 'selected' : '' ?>>Ce mois</option>
                            <option value="annee" <?= $periode == 'annee' ? 'selected' : '' ?>>Cette année</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i>Filtrer
                        </button>
                    </div>
                    <div class="col-md-7 text-end">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            Du <?= date('d/m/Y', strtotime($dateDebut)) ?> au <?= date('d/m/Y', strtotime($dateFin)) ?>
                        </small>
                    </div>
                </form>
            </div>
        </div>

        <!-- Cartes statistiques -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5><i class="fas fa-coins me-2"></i>Total Gains</h5>
                        <h2><?= number_format($totalGeneral ?? 0, 0, ',', ' ') ?> AR</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5><i class="fas fa-user-check me-2"></i>Gains opérateur principal</h5>
                        <h2><?= number_format($totalPrincipal ?? 0, 0, ',', ' ') ?> AR</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5><i class="fas fa-users me-2"></i>Gains autres opérateurs</h5>
                        <h2><?= number_format($totalAutres ?? 0, 0, ',', ' ') ?> AR</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5><i class="fas fa-exchange-alt me-2"></i>Transactions</h5>
                        <h2><?= $gainsPrincipal['total_transactions'] ?? 0 ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gains Opérateur Principal -->
        <div class="card mt-4">
            <div class="card-header bg-success text-white">
                <h5><i class="fas fa-home me-2"></i>Situation des frais de l'opérateur principal</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Montant</th>
                                <th>Pourcentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><i class="fas fa-minus-circle text-warning me-2"></i>Frais de retrait</td>
                                <td><strong><?= number_format($gainsPrincipal['frais_retrait'] ?? 0, 0, ',', ' ') ?> AR</strong></td>
                                <td><?= $pourcentages['frais_retrait'] ?>%</td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-exchange-alt text-info me-2"></i>Frais de transfert (barème)</td>
                                <td><strong><?= number_format($gainsPrincipal['frais_transfert_total'] ?? 0, 0, ',', ' ') ?> AR</strong></td>
                                <td><?= $pourcentages['frais_transfert'] ?>%</td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-external-link-alt text-warning me-2"></i>Dont frais transfert externe</td>
                                <td><strong><?= number_format($gainsPrincipal['frais_transfert_externe'] ?? 0, 0, ',', ' ') ?> AR</strong></td>
                                <td><?= $pourcentages['frais_transfert_externe'] ?>%</td>
                            </tr>
                            <tr class="table-success">
                                <td><strong><i class="fas fa-calculator me-2"></i>Total Principal</strong></td>
                                <td><strong><?= number_format($totalPrincipal ?? 0, 0, ',', ' ') ?> AR</strong></td>
                                <td><strong><?= $pourcentages['total_principal'] ?>%</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Gains Autres Opérateurs -->
        <div class="card mt-4">
            <div class="card-header bg-warning text-dark">
                <h5><i class="fas fa-external-link-alt me-2"></i>Situation des frais via les autres opérateurs</h5>
            </div>
            <div class="card-body">
                <?php if(empty($gainsAutres)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                        Aucune commission perçue
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Opérateur</th>
                                <th>Nb Transferts</th>
                                <th>Montant Total</th>
                                <th>Commission</th>
                                <th>Pourcentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($gainsAutres as $g): ?>
                            <tr>
                                <td><span class="badge bg-info"><?= $g['operateur_code'] ?? $g['operateur_nom'] ?></span></td>
                                <td><?= $g['nb_transferts'] ?></td>
                                <td><?= number_format($g['montant_total'] ?? 0, 0, ',', ' ') ?> AR</td>
                                <td><strong><?= number_format($g['total_commission'] ?? 0, 0, ',', ' ') ?> AR</strong></td>
                                <td><?= $g['pourcentage'] ?? 0 ?>%</td>
                            </tr>
                            <?php endforeach; ?>
                            <tr class="table-warning">
                                <td><strong>Total Autres</strong></td>
                                <td><?= array_sum(array_column($gainsAutres, 'nb_transferts')) ?></td>
                                <td><?= number_format(array_sum(array_column($gainsAutres, 'montant_total')), 0, ',', ' ') ?> AR</td>
                                <td><strong><?= number_format($totalAutres ?? 0, 0, ',', ' ') ?> AR</strong></td>
                                <td><strong><?= $pourcentages['total_autres'] ?>%</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Total Général -->
        <div class="card mt-4 border-primary">
            <div class="card-header bg-primary text-white">
                <h5><i class="fas fa-chart-pie me-2"></i>Total Général</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-6">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <small class="text-muted">Total Principal</small>
                                        <h4><?= number_format($totalPrincipal ?? 0, 0, ',', ' ') ?> AR</h4>
                                        <span class="badge bg-success"><?= $pourcentages['total_principal'] ?>%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <small class="text-muted">Total Autres</small>
                                        <h4><?= number_format($totalAutres ?? 0, 0, ',', ' ') ?> AR</h4>
                                        <span class="badge bg-warning text-dark"><?= $pourcentages['total_autres'] ?>%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h5><i class="fas fa-crown me-2"></i>Total des Gains</h5>
                                <h2><?= number_format($totalGeneral ?? 0, 0, ',', ' ') ?> AR</h2>
                                <small>100%</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>