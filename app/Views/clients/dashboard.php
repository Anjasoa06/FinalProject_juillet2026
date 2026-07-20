<!DOCTYPE html>
<html>
<head>
    <title>Mobile Money - Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-mobile-alt me-2"></i>Mobile Money
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text text-white me-3">
                    <i class="fas fa-user me-1"></i>
                    <?= session()->get('prenom') ?? '' ?> <?= session()->get('nom') ?? 'Client' ?>
                    <span class="badge bg-success ms-2">
                        <i class="fas fa-phone me-1"></i><?= session()->get('numero') ?>
                    </span>
                </span>
                <a href="/logout" class="btn btn-danger btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i>Deconnexion
                </a>
            </div>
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

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-body text-center">
                        <h5><i class="fas fa-wallet text-primary me-2"></i>Solde</h5>
                        <h2 class="text-success">
                            <?= number_format($client['solde'] ?? 0, 0, ',', ' ') ?> AR
                        </h2>
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>
                            <?= date('d/m/Y H:i') ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4 g-3">
            <div class="col-md-3">
                <a href="/depot" class="btn btn-success w-100 py-3">
                    <i class="fas fa-plus-circle fa-2x d-block mb-2"></i>
                    Depot
                </a>
            </div>
            <div class="col-md-3">
                <a href="/retrait" class="btn btn-warning w-100 py-3">
                    <i class="fas fa-minus-circle fa-2x d-block mb-2"></i>
                    Retrait
                </a>
            </div>
            <div class="col-md-3">
                <a href="/transfert" class="btn btn-info text-white w-100 py-3">
                    <i class="fas fa-exchange-alt fa-2x d-block mb-2"></i>
                    Transfert
                </a>
            </div>
            <div class="col-md-3">
                <a href="/historique" class="btn btn-secondary w-100 py-3">
                    <i class="fas fa-history fa-2x d-block mb-2"></i>
                    Historique
                </a>
            </div>
        </div>

        <?php if(isset($transactions) && !empty($transactions)): ?>
        <div class="mt-5">
            <h5><i class="fas fa-clock me-2"></i>Dernieres operations</h5>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Date</th>
                            <th>Reference</th>
                            <th>Type</th>
                            <th>Montant</th>
                            <th>Frais</th>
                            <th>Total</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($transactions as $op): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($op['created_at'])) ?></td>
                            <td><code><?= $op['reference'] ?? 'N/A' ?></code></td>
                            <td>
                                <?php 
                                $typeLabels = [1 => 'Depot', 2 => 'Retrait', 3 => 'Transfert'];
                                $typeColors = [1 => 'primary', 2 => 'warning', 3 => 'info'];
                                $typeId = $op['type_operation_id'] ?? 1;
                                ?>
                                <span class="badge bg-<?= $typeColors[$typeId] ?? 'secondary' ?>">
                                    <?= $typeLabels[$typeId] ?? 'Inconnu' ?>
                                </span>
                            </td>
                            <td><?= number_format($op['montant'], 0, ',', ' ') ?> AR</td>
                            <td><?= number_format($op['frais'], 0, ',', ' ') ?> AR</td>
                            <td><?= number_format($op['montant_total'], 0, ',', ' ') ?> AR</td>
                            <td>
                                <span class="badge bg-<?= $op['statut'] == 'reussie' ? 'success' : 'danger' ?>">
                                    <?= $op['statut'] ?? 'Reussie' ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>