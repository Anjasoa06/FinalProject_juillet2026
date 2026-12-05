<?php
$titre = 'Types d\'opérations';
$icon = 'tag';
?>

<?= view('layouts/operator_header', ['titre' => $titre, 'icon' => $icon]) ?>

<div class="fade-in">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Ajouter un type d'opération</h5>
        </div>
        <div class="card-body">
            <form action="/operateur/types/store" method="post" class="row g-3">
                <?= csrf_field() ?>
                <div class="col-md-3">
                    <input type="text" name="code" class="form-control" placeholder="Code (ex: DEPOT)" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="libelle" class="form-control" placeholder="Libellé (ex: Dépôt)" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="description" class="form-control" placeholder="Description (optionnel)">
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
                            <th>Code</th>
                            <th>Libellé</th>
                            <th>Description</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($types)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-inbox d-block mb-2" style="font-size:2rem; color:#ddd;"></i>
                                Aucun type d'opération
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($types as $t): ?>
                        <tr>
                            <td><?= $t['id'] ?></td>
                            <td><span class="badge bg-primary"><?= $t['code'] ?></span></td>
                            <td><strong><?= $t['libelle'] ?></strong></td>
                            <td><?= $t['description'] ?? '-' ?></td>
                            <td>
                                <span class="badge-status <?= $t['actif'] ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $t['actif'] ? 'Actif' : 'Inactif' ?>
                                </span>
                            </td>
                            <td>
                                <a href="/operateur/types/delete/<?= $t['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce type ?')">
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