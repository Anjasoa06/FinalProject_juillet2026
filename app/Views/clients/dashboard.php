<?php
$titre = 'Tableau de bord';
?>

<?= view('layouts/client_header', ['titre' => $titre]) ?>

<div class="fade-in">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-primary">
                <div class="stat-icon"><i class="fas fa-wallet"></i></div>
                <div class="stat-label">Mon solde</div>
                <div class="stat-number"><?= number_format($client['solde'] ?? 0, 0, ',', ' ') ?> <small style="font-size:0.9rem;">Ar</small></div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-info">
                <div class="stat-icon"><i class="fas fa-user"></i></div>
                <div class="stat-label">Client</div>
                <div class="stat-number" style="font-size:1.6rem;"><?= ($client['prenom'] ?? '') . ' ' . ($client['nom'] ?? 'Client') ?></div>
                <small style="opacity:0.8;"><?= $client['numero'] ?? '' ?></small>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="stat-card stat-warning">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-label">Derniere activite</div>
                <div class="stat-number" style="font-size:1.4rem;"><?= isset($transactions[0]) ? date('d/m/Y H:i', strtotime($transactions[0]['created_at'])) : 'Aucune' ?></div>
            </div>
        </div>
    </div>
    
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <a href="/depot" class="btn-action btn-depot">
                <i class="fas fa-plus-circle"></i>
                <span>Deposer</span>
            </a>
        </div>
        <div class="col-md-3">
            <a href="/retrait" class="btn-action btn-retrait">
                <i class="fas fa-minus-circle"></i>
                <span>Retirer</span>
            </a>
        </div>
        <div class="col-md-3">
            <a href="/transfert" class="btn-action btn-transfert">
                <i class="fas fa-exchange-alt"></i>
                <span>Transferer</span>
            </a>
        </div>
        <div class="col-md-3">
            <a href="/historique" class="btn-action btn-historique">
                <i class="fas fa-history"></i>
                <span>Historique</span>
            </a>
        </div>
    </div>
    
    <?php if(isset($transactions) && !empty($transactions)): ?>
    <div class="card">
        <div class="card-header bg-dark text-white">
            <i class="fas fa-clock me-2"></i> Dernieres operations
        </div>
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
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($transactions as $op): ?>
                        <?php 
                        $typeLabels = [1 => 'Depot', 2 => 'Retrait', 3 => 'Transfert'];
                        $typeColors = [1 => 'badge-success', 2 => 'badge-warning', 3 => 'badge-info'];
                        ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($op['created_at'])) ?></td>
                            <td><code><?= $op['reference'] ?? 'N/A' ?></code></td>
                            <td><span class="badge-status <?= $typeColors[$op['type_operation_id'] ?? 1] ?? 'badge-secondary' ?>"><?= $typeLabels[$op['type_operation_id'] ?? 1] ?? 'Inconnu' ?></span></td>
                            <td><?= number_format($op['montant'], 0, ',', ' ') ?> Ar</td>
                            <td><?= number_format($op['frais'], 0, ',', ' ') ?> Ar</td>
                            <td><span class="badge-status <?= ($op['statut'] ?? 'reussie') == 'reussie' ? 'badge-success' : 'badge-danger' ?>"><?= ucfirst($op['statut'] ?? 'Reussie') ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <i class="fas fa-inbox"></i>
        <h5>Aucune transaction</h5>
        <p class="text-muted">Commencez par effectuer une operation</p>
    </div>
    <?php endif; ?>
</div>

<?= view('layouts/client_footer') ?>