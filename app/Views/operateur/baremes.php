<?php
$titre = 'Barèmes de frais';
$icon = 'table';
?>

<?= view('layouts/operator_header', ['titre' => $titre, 'icon' => $icon]) ?>

<div class="fade-in">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Ajouter un barème</h5>
        </div>
        <div class="card-body">
            <form action="/operateur/baremes/store" method="post" class="row g-3">
                <?= csrf_field() ?>
                <div class="col-md-3">
                    <select name="type_operation_id" class="form-select" required>
                        <option value="">Type d'opération</option>
                        <?php foreach($types as $t): ?>
                        <option value="<?= $t['id'] ?>"><?= $t['libelle'] ?> (<?= $t['code'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="montant_min" class="form-control" placeholder="Min" required>
                </div>
                <div class="col-md-2">
                    <input type="number" name="montant_max" class="form-control" placeholder="Max" required>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" name="taux_pourcentage" class="form-control" placeholder="Taux %" required>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-success w-100"><i class="fas fa-save me-1"></i></button>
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
                            <th>Type</th>
                            <th>Min (Ar)</th>
                            <th>Max (Ar)</th>
                            <th>Taux (%)</th>
                            <th>Frais fixe</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($baremes)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-inbox d-block mb-2" style="font-size:2rem; color:#ddd;"></i>
                                Aucun barème
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($baremes as $b): ?>
                        <tr>
                            <td><?= $b['id'] ?></td>
                            <td><span class="badge bg-info"><?= $b['type_code'] ?? 'N/A' ?></span></td>
                            <td><?= number_format($b['montant_min'], 0, ',', ' ') ?></td>
                            <td><?= number_format($b['montant_max'], 0, ',', ' ') ?></td>
                            <td><?= $b['taux_pourcentage'] ?>%</td>
                            <td><?= number_format($b['frais_fixe'] ?? 0, 0, ',', ' ') ?></td>
                            <td>
                                <span class="badge-status <?= $b['actif'] ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $b['actif'] ? 'Actif' : 'Inactif' ?>
                                </span>
                            </td>
                            <td>
                                <a href="/operateur/baremes/delete/<?= $b['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce barème ?')">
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