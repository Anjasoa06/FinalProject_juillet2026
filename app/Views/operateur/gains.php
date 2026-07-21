<?php
$titre = 'Situation des gains';
$icon = 'coins';
?>

<?= view('layouts/operator_header', ['titre' => $titre, 'icon' => $icon]) ?>

<div class="fade-in">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card stat-primary">
                <div class="stat-icon"><i class="fas fa-coins"></i></div>
                <div class="stat-label">Total des gains</div>
                <div class="stat-number"><?= number_format($totalFrais ?? 0, 0, ',', ' ') ?> <small style="font-size:0.8rem;">Ar</small></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-success">
                <div class="stat-icon"><i class="fas fa-exchange-alt"></i></div>
                <div class="stat-label">Total transactions</div>
                <div class="stat-number"><?= $totalTransactions ?? 0 ?></div>
            </div>
        </div>
    </div>
    
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-chart-pie me-2"></i> Gains par type d'opération
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Transactions</th>
                                    <th>Total frais</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($gainsParType)): ?>
                                    <?php foreach ($gainsParType as $gain): ?>
                                    <tr>
                                        <td><strong><?= $gain->type_operation ?></strong></td>
                                        <td><?= $gain->nombre_transactions ?></td>
                                        <td><?= number_format($gain->total_frais, 0, ',', ' ') ?> Ar</td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Aucune donnée</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-calendar-alt me-2"></i> Derniers jours
                </div>
                <div class="card-body p-0" style="max-height: 350px; overflow-y: auto;">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Transactions</th>
                                    <th>Frais</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($gainsJournaliers)): ?>
                                    <?php foreach (array_slice($gainsJournaliers, 0, 15) as $gain): ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($gain->date)) ?></td>
                                        <td><?= $gain->nombre_transactions ?></td>
                                        <td><?= number_format($gain->total_frais, 0, ',', ' ') ?> Ar</td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Aucune donnée</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-3">
        <a href="<?= base_url('operateur/gains-journaliers') ?>" class="btn btn-info">
            <i class="fas fa-calendar-alt me-2"></i> Voir détails journaliers
        </a>
    </div>
</div>

<?= view('layouts/operator_footer') ?>