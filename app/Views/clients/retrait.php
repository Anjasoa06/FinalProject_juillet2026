<!DOCTYPE html>
<html>
<head>
    <title>Mobile Money - Retrait</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning">
                        <h4 class="mb-0">
                            <i class="fas fa-minus-circle me-2"></i>Effectuer un retrait
                        </h4>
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
                            Des frais seront appliques selon le bareme de l'operateur
                        </div>
                        <form action="/retrait" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Montant (AR)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                                    <input type="number" name="montant" class="form-control form-control-lg" 
                                           min="100" step="100" placeholder="1000" required>
                                </div>
                                <small class="text-muted">Montant minimum: 100 AR</small>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>