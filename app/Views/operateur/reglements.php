<?php
$titre = 'Montants à envoyer';
$icon = 'hand-holding-usd';
?>

<?= view('layouts/operator_header', ['titre' => $titre, 'icon' => $icon]) ?>

<div class="fade-in">
    <div class="card mb-4">
        <div class="card-body">
            <form method="get" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Période</label>
                    <select name="periode" class="form-select">
                        <option value="jour" <?= ($periode ?? 'jour') == 'jour' ? 'selected' : '' ?>>Aujourd'hui</option>
                        <option value="semaine" <?= ($periode ?? '') == 'semaine' ? 'selected' : '' ?>>Cette semaine</option>
                        <option value="mois" <?= ($periode ?? '') == 'mois' ? 'selected' : '' ?>>Ce mois</option>
                        <option value="annee" <?= ($periode ?? '') == 'annee' ? 'selected' : '' ?>>Cette année</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i>Filtrer</button>
                </div>
                <div class="col-md-7 text-end">
                    <small class="text-muted">Du <?= date('d/m/Y', strtotime($dateDebut ?? 'now')) ?> au <?= date('d/m/Y', strtotime($dateFin ?? 'now')) ?></small>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card stat-primary">
                <div class="stat-icon"><i class="fas fa-exchange-alt"></i></div>
                <div class="stat-label">Montant transféré</div>
                <div class="stat-number"><?= number_format($totalTransfere ?? 0, 0, ',', ' ') ?> Ar</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-warning">
                <div class="stat-icon"><i class="fas fa-percent"></i></div>
                <div class="stat-label">Commission totale</div>
                <div class="stat-number"><?= number_format($totalCommission ?? 0, 0, ',', ' ') ?> Ar</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-success">
                <div class="stat-icon"><i class="fas fa-hand-holding-usd"></i></div>
                <div class="stat-label">Montant à envoyer</div>
                <div class="stat-number"><?= number_format($totalAEnvoyer ?? 0, 0, ',', ' ') ?> Ar</div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="fas fa-table me-2"></i>Montants par opérateur</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Opérateur</th>
                            <th>Nb transferts</th>
                            <th>Montant transféré</th>
                            <th>Commission</th>
                            <th>Montant à envoyer</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($montants)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox d-block mb-2" style="font-size:2rem; color:#ddd;"></i>
                                    Aucun transfert inter-opérateur sur la période
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($montants as $row): ?>
                                <tr>
                                    <td>
                                        <strong><?= esc($row['operateur_nom'] ?? 'Inconnu') ?></strong>
                                        <br><small class="text-muted"><?= esc($row['operateur_code'] ?? '-') ?></small>
                                    </td>
                                    <td><?= (int) ($row['nb_transferts'] ?? 0) ?></td>
                                    <td><?= number_format($row['montant_transfere'] ?? 0, 0, ',', ' ') ?> Ar</td>
                                    <td><?= number_format($row['commission_totale'] ?? 0, 0, ',', ' ') ?> Ar</td>
                                    <td><strong><?= number_format($row['montant_a_envoyer'] ?? 0, 0, ',', ' ') ?> Ar</strong></td>
                                    <td><span class="badge bg-warning text-dark">En attente</span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Détail des transactions concernées</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Opérateur</th>
                            <th>Expéditeur</th>
                            <th>Destinataire</th>
                            <th>Montant</th>
                            <th>Commission</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transactions)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox d-block mb-2" style="font-size:2rem; color:#ddd;"></i>
                                    Aucune transaction externe
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($transactions as $t): ?>
                                <tr>
                                    <td><code><?= esc($t['reference'] ?? 'N/A') ?></code></td>
                                    <td><?= esc($t['operateur_destinataire_code'] ?? $t['operateur_destinataire_nom'] ?? '-') ?></td>
                                    <td><?= esc(($t['expediteur_prenom'] ?? '') . ' ' . ($t['expediteur_nom'] ?? '')) ?></td>
                                    <td><?= esc(($t['destinataire_prenom'] ?? '') . ' ' . ($t['destinataire_nom'] ?? '')) ?></td>
                                    <td><?= number_format($t['montant'] ?? 0, 0, ',', ' ') ?> Ar</td>
                                    <td><?= number_format($t['commission_inter_operateur'] ?? 0, 0, ',', ' ') ?> Ar</td>
                                    <td><?= !empty($t['created_at']) ? date('d/m/Y H:i', strtotime($t['created_at'])) : '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/operator_footer') ?>