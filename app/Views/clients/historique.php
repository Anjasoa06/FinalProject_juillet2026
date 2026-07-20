<!DOCTYPE html>
<html>
<head>
    <title>Mobile Money - Historique</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-history me-2"></i>Historique des operations
                </h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <a href="/dashboard" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Retour au dashboard
                    </a>
                </div>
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
                                <th>Destinataire/Expediteur</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($transactions)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-3x d-block mb-3"></i>
                                    Aucune transaction effectuee
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach($transactions as $op): ?>
                            <?php 
                            $typeLabels = [1 => 'Depot', 2 => 'Retrait', 3 => 'Transfert'];
                            $typeColors = [1 => 'primary', 2 => 'warning', 3 => 'info'];
                            $typeId = $op['type_operation_id'] ?? 1;
                            
                            $destInfo = '';
                            if ($typeId == 3) {
                                if ($op['expediteur_id'] == session()->get('client_id')) {
                                    $destInfo = 'Vers: ' . ($clientMap[$op['destinataire_id']] ?? 'Inconnu');
                                } else {
                                    $destInfo = 'De: ' . ($clientMap[$op['expediteur_id']] ?? 'Inconnu');
                                }
                            }
                            ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($op['created_at'])) ?></td>
                                <td><code><?= $op['reference'] ?? 'N/A' ?></code></td>
                                <td>
                                    <span class="badge bg-<?= $typeColors[$typeId] ?? 'secondary' ?>">
                                        <?= $typeLabels[$typeId] ?? 'Inconnu' ?>
                                    </span>
                                </td>
                                <td><?= number_format($op['montant'], 0, ',', ' ') ?> AR</td>
                                <td><?= number_format($op['frais'], 0, ',', ' ') ?> AR</td>
                                <td><?= number_format($op['montant_total'], 0, ',', ' ') ?> AR</td>
                                <td><?= $destInfo ?: '-' ?></td>
                                <td>
                                    <span class="badge bg-<?= $op['statut'] == 'reussie' ? 'success' : 'danger' ?>">
                                        <?= $op['statut'] ?? 'Reussie' ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if(!empty($transactions)): ?>
                <div class="mt-3">
                    <small class="text-muted">
                        Total: <?= count($transactions) ?> operations
                    </small>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>