<!DOCTYPE html>
<html>
<head>
    <title>Mobile Money - Transfert</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-exchange-alt me-2"></i>Effectuer un transfert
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
                            Des frais seront appliques selon le bareme de l'operateur<br>
                            Les frais de transfert et la commission inter-operateur sont debites immediatement du solde de l'expediteur<br>
                            <strong>Transfert multiple:</strong> Separez les numeros par des virgules<br>
                            <small>Exemple: 0341234567, 0341234568, 0341234569</small>
                        </div>
                        <form action="/transfert" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Numeros du/des destinataire(s)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="text" name="numeros" class="form-control form-control-lg" 
                                           placeholder="0341234567, 0341234568" required>
                                </div>
                                <small class="text-muted">
                                    Format: 0341234567 (10 chiffres)<br>
                                    Pour plusieurs: 0341234567, 0341234568, 0341234569
                                </small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Montant total (AR)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                                    <input type="number" name="montant" class="form-control form-control-lg" 
                                           min="100" step="100" placeholder="1000" required>
                                </div>
                                <small class="text-muted">
                                    Montant minimum total: 100 AR<br>
                                    Le montant sera divise entre les destinataires
                                </small>
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="payer_directement" id="payer_directement" value="1" checked>
                                    <label class="form-check-label fw-bold" for="payer_directement">
                                        Payer directement les frais de transfert et la commission
                                    </label>
                                </div>
                                <small class="text-muted">
                                    Le montant total debite inclut automatiquement les frais classiques et, si besoin, la commission inter-operateur.
                                </small>
                            </div>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Tous les numeros doivent etre du <strong>meme operateur</strong>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-info btn-lg text-white">
                                    <i class="fas fa-paper-plane me-2"></i>Transferer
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