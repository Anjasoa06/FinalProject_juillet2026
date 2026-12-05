<?php
$titre = 'Gestion des préfixes';
$icon = 'hashtag';
?>

<?= view('layouts/operator_header', ['titre' => $titre, 'icon' => $icon]) ?>

<div class="fade-in">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted">Liste des préfixes autorisés par l'opérateur</p>
    </div>
    
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Ajouter un préfixe</h5>
        </div>
        <div class="card-body">
            <form action="/operateur/prefixes/store" method="post" class="row g-3">
                <?= csrf_field() ?>
                <div class="col-md-3">
                    <input type="text" name="prefixe" class="form-control" placeholder="034" maxlength="3" required>
                </div>
                <div class="col-md-5">
                    <select name="operateur_id" class="form-select" required>
                        <option value="">Sélectionner un opérateur</option>
                        <?php foreach($operateurs as $o): ?>
                            <option value="<?= $o['id'] ?>"><?= $o['nom'] ?> (<?= $o['code'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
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
                            <th>Préfixe</th>
                            <th>Opérateur</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($prefixes)): ?>
                            <?php foreach ($prefixes as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td><strong><?= $p['prefixe'] ?></strong></td>
                                <td>
                                    <?php if($p['operateur_nom']): ?>
                                        <span class="badge bg-info"><?= $p['operateur_nom'] ?> (<?= $p['operateur_code'] ?>)</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Non assigné</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($p['is_other_operator']): ?>
                                        <span class="badge bg-warning text-dark"><i class="fas fa-external-link-alt me-1"></i>Autre opérateur</span>
                                    <?php else: ?>
                                        <span class="badge bg-success"><i class="fas fa-home me-1"></i>Principal</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="/operateur/prefixes/delete/<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce préfixe ?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox d-block mb-2" style="font-size:2rem; color:#ddd;"></i>
                                    Aucun préfixe
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/operator_footer') ?>