<?php
$titre = 'Retrait';
?>

<?= view('layouts/client_header', ['titre' => $titre]) ?>

<div class="fade-in">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning">
                    <h5 class="mb-0"><i class="fas fa-minus-circle me-2"></i>Effectuer un retrait</h5>
                </div>
                <div class="card-body">
                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Des frais seront appliques selon le bareme de l'operateur.
                    </div>
                    
                    <form action="/retrait" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Montant (Ar)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                                <input type="number" name="montant" class="form-control form-control-lg" 
                                       min="100" step="100" placeholder="1000" required>
                            </div>
                            <small class="text-muted">Montant minimum: 100 Ar</small>
                        </div>
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input type="checkbox" class="form-check-input" id="inclure_frais" name="inclure_frais" value="1">
                                <label class="form-check-label fw-bold" for="inclure_frais">
                                    <i class="fas fa-calculator me-1"></i>Inclure les frais dans le montant
                                </label>
                            </div>
                            <small class="text-muted">
                                Active: les frais sont deduits du montant envoye<br>
                                Desactive: les frais sont ajoutes au montant
                            </small>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-check-circle me-2"></i>Retirer
                            </button>
                            <a href="/dashboard" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Retour au dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/client_footer') ?>