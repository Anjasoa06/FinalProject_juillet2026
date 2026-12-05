<?php
$titre = 'Gestion des opérateurs';
$icon = 'building';
?>

<?= view('layouts/operator_header', ['titre' => $titre, 'icon' => $icon]) ?>

<div class="fade-in">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Ajouter un opérateur</h5>
        </div>
        <div class="card-body">
            <form action="/operateur/operateurs/store" method="post" class="row g-3">
                <?= csrf_field() ?>
                <div class="col-md-4">
                    <input type="text" name="nom" class="form-control" placeholder="Nom de l'opérateur" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="code" class="form-control" placeholder="Code (ex: OM)" required>
                </div>
                <div class="col-md-3">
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
                            <th>Nom</th>
                            <th>Code</th>
                            <th>Description</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($operateurs)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-inbox d-block mb-2" style="font-size:2rem; color:#ddd;"></i>
                                Aucun opérateur
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($operateurs as $o): ?>
                        <tr>
                            <td><?= $o['id'] ?></td>
                            <td><strong><?= $o['nom'] ?></strong></td>
                            <td><span class="badge bg-primary"><?= $o['code'] ?></span></td>
                            <td><?= $o['description'] ?? '-' ?></td>
                            <td>
                                <span class="badge-status <?= $o['actif'] ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $o['actif'] ? 'Actif' : 'Inactif' ?>
                                </span>
                            </td>
                            <td>
                                <a href="/operateur/operateurs/delete/<?= $o['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet opérateur ?')">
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