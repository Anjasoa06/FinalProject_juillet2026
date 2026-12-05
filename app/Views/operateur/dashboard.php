<?php
$titre = 'Tableau de bord - Opérateur';
$icon = 'chart-pie';
?>

<?= view('layouts/operator_header', ['titre' => $titre, 'icon' => $icon]) ?>

<div class="fade-in">
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card stat-primary">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-label">Total clients</div>
                <div class="stat-number"><?= $totalClients ?? 0 ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card stat-success">
                <div class="stat-icon"><i class="fas fa-exchange-alt"></i></div>
                <div class="stat-label">Transactions</div>
                <div class="stat-number"><?= $totalTransactions ?? 0 ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card stat-warning">
                <div class="stat-icon"><i class="fas fa-coins"></i></div>
                <div class="stat-label">Total gains</div>
                <div class="stat-number"><?= number_format($totalFrais ?? 0, 0, ',', ' ') ?> <small style="font-size:0.8rem;">Ar</small></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card stat-info">
                <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
                <div class="stat-label">Gains aujourd'hui</div>
                <div class="stat-number"><?= number_format($gainsToday ?? 0, 0, ',', ' ') ?> <small style="font-size:0.8rem;">Ar</small></div>
            </div>
        </div>
    </div>
    
    <div class="row g-3">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-clock me-2"></i> Dernieres transactions
                </div>
                <div class="card-body p-0" style="max-height: 350px; overflow-y: auto;">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Montant</th>
                                    <th>Frais</th>
                                    <th>Expediteur</th>
                                    <th>Destinataire</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($dernieresTransactions)): ?>
                                    <?php foreach ($dernieresTransactions as $t): ?>
                                    <tr>
                                        <td><?= date('d/m H:i', strtotime($t->created_at)) ?></td>
                                        <td><span class="badge-status <?= $t->type_nom == 'Depot' ? 'badge-success' : ($t->type_nom == 'Retrait' ? 'badge-warning' : 'badge-info') ?>"><?= $t->type_nom ?></span></td>
                                        <td><?= number_format($t->montant, 0, ',', ' ') ?> Ar</td>
                                        <td><?= number_format($t->frais, 0, ',', ' ') ?> Ar</td>
                                        <td><?= ($t->expediteur_prenom ?? '') . ' ' . ($t->expediteur_nom ?? '-') ?></td>
                                        <td><?= ($t->destinataire_prenom ?? '') . ' ' . ($t->destinataire_nom ?? '-') ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" class="text-center text-muted py-4">Aucune transaction</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-trophy me-2"></i> Top clients
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <?php if (!empty($topClients)): ?>
                            <?php foreach ($topClients as $index => $client): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><span class="badge bg-secondary me-2"><?= $index + 1 ?></span> <?= $client->prenom ?? '' ?> <?= $client->nom ?? '' ?></span>
                                <span class="fw-bold text-success"><?= number_format($client->solde ?? 0, 0, ',', ' ') ?> Ar</span>
                            </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item text-center text-muted py-4">Aucun client</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/operator_footer') ?>