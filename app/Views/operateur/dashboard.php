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
                        <h5><i class="fas fa-coins me-2"></i>Gains</h5>
                        <h2><?= number_format($total_gains ?? 0, 0, ',', ' ') ?> AR</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5><i class="fas fa-wallet me-2"></i>Solde Total</h5>
                        <h2><?= number_format($total_solde ?? 0, 0, ',', ' ') ?> AR</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-3">
                <a href="/operateur/prefixes" class="btn btn-outline-dark w-100 py-3">
                    <i class="fas fa-phone me-2"></i>Préfixes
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
                <a href="/operateur/gains" class="btn btn-outline-dark w-100 py-3">
                    <i class="fas fa-chart-line me-2"></i>Gains
                </a>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Dernières transactions</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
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
                                        <td><?= $t['reference'] ?? 'N/A' ?></td>
                                        <td><?= $t['type_operation_id'] ?></td>
                                        <td><?= number_format($t['montant'], 0, ',', ' ') ?> AR</td>
                                        <td><?= number_format($t['frais'], 0, ',', ' ') ?> AR</td>
                                        <td><span class="badge bg-success"><?= $t['statut'] ?? 'Réussie' ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" class="text-center">Aucune transaction</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>