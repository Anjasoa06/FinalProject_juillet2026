<?php
$titre = 'Commissions inter-opérateurs';
$icon = 'percent';
?>

<?= view('layouts/operator_header', ['titre' => $titre, 'icon' => $icon]) ?>

<div class="fade-in">
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        Cette page configure le pourcentage additionnel appliqué aux transferts vers les autres opérateurs détectés par leurs préfixes.
    </div>
    
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Ajouter une commission</h5>
        </div>
        <div class="card-body">
            <form action="/operateur/commissions/store" method="post" class="row g-3">
                <?= csrf_field() ?>
                <div class="col-md-3">
                    <select name="operateur_source_id" class="form-select" required>
                        <option value="">Opérateur source</option>
                        <?php foreach($operateurs as $o): ?>
                            <option value="<?= $o['id'] ?>"><?= $o['nom'] ?> (<?= $o['code'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="operateur_destination_id" class="form-select" required>
                        <option value="">Opérateur destination</option>
                        <?php foreach($operateurs as $o): ?>
                            <option value="<?= $o['id'] ?>"><?= $o['nom'] ?> (<?= $o['code'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" name="pourcentage" class="form-control" placeholder="Taux %" required>
                </div>
                <div class="col-md-2">
                    <input type="number" name="frais_fixe" class="form-control" placeholder="Frais fixe" value="0">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success w-100"><i class="fas fa-save me-1"></i>Ajouter</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Source</th>
                            <th>Destination</th>
                            <th>Taux (%)</th>
                            <th>Frais fixe</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($commissions)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox d-block mb-2" style="font-size:2rem; color:#ddd;"></i>
                                Aucune commission
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($commissions as $c): ?>
                        <tr>
                            <td><?= $c['id'] ?></td>
                            <td><span class="badge bg-info"><?= $c['source_code'] ?? $c['source_nom'] ?></span></td>
                            <td><span class="badge bg-warning text-dark"><?= $c['dest_code'] ?? $c['dest_nom'] ?></span></td>
                            <td><strong><?= $c['pourcentage'] ?>%</strong></td>
                            <td><?= number_format($c['frais_fixe'], 0, ',', ' ') ?> Ar</td>
                            <td>
                                <span class="badge-status <?= $c['actif'] ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $c['actif'] ? 'Actif' : 'Inactif' ?>
                                </span>
                            </td>
                            <td>
                                <a href="/operateur/commissions/delete/<?= $c['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette commission ?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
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