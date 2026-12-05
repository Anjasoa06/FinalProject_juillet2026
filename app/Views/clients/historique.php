<?php
$titre = 'Historique';
?>

<?= view('layouts/client_header', ['titre' => $titre]) ?>

<div class="fade-in">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted">Historique complet de vos operations</p>
        <a href="/dashboard" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour
        </a>
    </div>
    
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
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
                                <i class="fas fa-inbox d-block mb-2" style="font-size:3rem; color:#ddd;"></i>
                                Aucune transaction effectuee
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($transactions as $op): ?>
                        <?php 
                        $typeLabels = [1 => 'Depot', 2 => 'Retrait', 3 => 'Transfert'];
                        $typeColors = [1 => 'badge-success', 2 => 'badge-warning', 3 => 'badge-info'];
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
                            <td><span class="badge-status <?= $typeColors[$typeId] ?? 'badge-secondary' ?>"><?= $typeLabels[$typeId] ?? 'Inconnu' ?></span></td>
                            <td><?= number_format($op['montant'], 0, ',', ' ') ?> Ar</td>
                            <td><?= number_format($op['frais'], 0, ',', ' ') ?> Ar</td>
                            <td><?= number_format($op['montant_total'], 0, ',', ' ') ?> Ar</td>
                            <td><?= $destInfo ?: '-' ?></td>
                            <td><span class="badge-status <?= ($op['statut'] ?? 'reussie') == 'reussie' ? 'badge-success' : 'badge-danger' ?>"><?= ucfirst($op['statut'] ?? 'Reussie') ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <?php if(!empty($transactions)): ?>
    <div class="mt-3">
        <small class="text-muted">Total: <?= count($transactions) ?> operations</small>
    </div>
    <?php endif; ?>
</div>

<?= view('layouts/client_footer') ?>