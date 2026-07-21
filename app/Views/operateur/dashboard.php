<!DOCTYPE html>
<html>
<head>
    <title>Opérateur - Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-user-cog me-2"></i>Opérateur</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text text-white me-3">
                    <i class="fas fa-user me-1"></i><?= session()->get('operateur_email') ?>
                </span>
                <a href="/operateur/logout" class="btn btn-danger btn-sm">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Statistiques générales -->
        <div class="row">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5><i class="fas fa-users me-2"></i>Clients</h5>
                        <h2><?= $total_clients ?? 0 ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5><i class="fas fa-exchange-alt me-2"></i>Transactions</h5>
                        <h2><?= $total_transactions ?? 0 ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5><i class="fas fa-coins me-2"></i>Total Gains</h5>
                        <h2><?= number_format($total_gains ?? 0, 0, ',', ' ') ?> FCFA</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5><i class="fas fa-wallet me-2"></i>Solde Total</h5>
                        <h2><?= number_format($total_solde ?? 0, 0, ',', ' ') ?> FCFA</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Détail des gains -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card text-white bg-secondary">
                    <div class="card-body">
                        <h5><i class="fas fa-minus-circle me-2"></i>Frais de retrait</h5>
                        <h3><?= number_format($frais_retrait ?? 0, 0, ',', ' ') ?> FCFA</h3>
                        <small>Frais perçus sur les retraits</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-dark">
                    <div class="card-body">
                        <h5><i class="fas fa-exchange-alt me-2"></i>Frais de transfert</h5>
                        <h3><?= number_format($frais_transfert ?? 0, 0, ',', ' ') ?> FCFA</h3>
                        <small>Frais perçus sur les transferts</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-danger">
                    <div class="card-body">
                        <h5><i class="fas fa-external-link-alt me-2"></i>Commissions autres opérateurs</h5>
                        <h3><?= number_format($commissions_autres ?? 0, 0, ',', ' ') ?> FCFA</h3>
                        <small>Commissions perçues sur les transferts externes</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Détail des commissions par opérateur -->
        <?php if(!empty($commissions_par_operateur)): ?>
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5><i class="fas fa-building me-2"></i>Détail des commissions par opérateur</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Opérateur</th>
                                        <th>Code</th>
                                        <th>Nombre de transferts</th>
                                        <th>Commission totale</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($commissions_par_operateur as $c): ?>
                                    <tr>
                                        <td><strong><?= $c['operateur_nom'] ?? '-' ?></strong></td>
                                        <td><span class="badge bg-info"><?= $c['operateur_code'] ?? '-' ?></span></td>
                                        <td><?= $c['nb_transferts'] ?? 0 ?></td>
                                        <td><strong class="text-danger"><?= number_format($c['total_commission'] ?? 0, 0, ',', ' ') ?> FCFA</strong></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="table-warning">
                                    <tr>
                                        <th colspan="3" class="text-end">Total commissions</th>
                                        <th><strong><?= number_format($commissions_autres ?? 0, 0, ',', ' ') ?> FCFA</strong></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Menu de navigation -->
        <div class="row mt-4 g-3">
            <div class="col-md-3">
                <a href="/operateur/operateurs" class="btn btn-outline-dark w-100 py-3">
                    <i class="fas fa-building me-2"></i>Opérateurs
                </a>
            </div>
            <div class="col-md-3">
                <a href="/operateur/prefixes" class="btn btn-outline-dark w-100 py-3">
                    <i class="fas fa-phone me-2"></i>Préfixes
                </a>
            </div>
            <div class="col-md-3">
                <a href="/operateur/commissions" class="btn btn-outline-dark w-100 py-3">
                    <i class="fas fa-percent me-2"></i>Commissions
                </a>
            </div>
            <div class="col-md-3">
                <a href="/operateur/gains" class="btn btn-outline-dark w-100 py-3">
                    <i class="fas fa-chart-line me-2"></i>Gains
                </a>
            </div>
            <div class="col-md-3">
                <a href="/operateur/reglements" class="btn btn-outline-dark w-100 py-3">
                    <i class="fas fa-money-bill-wave me-2"></i>Montants à envoyer
                </a>
            </div>
            <div class="col-md-3">
                <a href="/operateur/types" class="btn btn-outline-dark w-100 py-3">
                    <i class="fas fa-tag me-2"></i>Types d'opérations
                </a>
            </div>
            <div class="col-md-3">
                <a href="/operateur/baremes" class="btn btn-outline-dark w-100 py-3">
                    <i class="fas fa-table me-2"></i>Barèmes de frais
                </a>
            </div>
            <div class="col-md-3">
                <a href="/operateur/clients" class="btn btn-outline-dark w-100 py-3">
                    <i class="fas fa-users me-2"></i>Clients
                </a>
            </div>
        </div>

        <!-- Dernières transactions -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-clock me-2"></i>Dernières transactions</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Date</th>
                                        <th>Référence</th>
                                        <th>Type</th>
                                        <th>Montant</th>
                                        <th>Frais</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($recent_transactions)): ?>
                                        <?php foreach($recent_transactions as $t): ?>
                                        <tr>
                                            <td><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></td>
                                            <td><code><?= $t['reference'] ?? 'N/A' ?></code></td>
                                            <td>
                                                <span class="badge bg-<?= $t['type_code'] == 'DEPOT' ? 'success' : ($t['type_code'] == 'RETRAIT' ? 'warning' : 'info') ?>">
                                                    <?= $t['type_libelle'] ?? $t['type_operation_id'] ?>
                                                </span>
                                            </td>
                                            <td><?= number_format($t['montant'], 0, ',', ' ') ?> FCFA</td>
                                            <td><?= number_format($t['frais'], 0, ',', ' ') ?> FCFA</td>
                                            <td>
                                                <span class="badge bg-<?= $t['statut'] == 'reussie' ? 'success' : 'danger' ?>">
                                                    <?= $t['statut'] ?? 'Réussie' ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                            Aucune transaction
                                        </td></tr>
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