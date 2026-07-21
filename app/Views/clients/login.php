<!DOCTYPE html>
<html>
<head>
    <title>Mobile Money - Connexion</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a237e, #0d47a1);
        }
        .login-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 420px;
        }
        .login-card .brand {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-card .brand i {
            font-size: 3rem;
            color: #1a237e;
        }
        .login-card .brand h3 {
            font-weight: 700;
            color: #1a237e;
            margin-top: 10px;
        }
        .btn-login {
            background: linear-gradient(135deg, #1a237e, #0d47a1);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(26, 35, 126, 0.3);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="brand">
                <i class="fas fa-mobile-alt"></i>
                <h3>Mobile Money</h3>
                <p class="text-muted">Connexion client</p>
            </div>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            
            <form action="<?= site_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label fw-bold">Numero de telephone</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                        <input type="text" name="numero" class="form-control form-control-lg" 
                               maxlength="10" placeholder="0341234567" required>
                    </div>
                    <small class="text-muted">Format: 0341234567 (10 chiffres)</small>
                </div>
                <button type="submit" class="btn btn-login w-100 btn-lg text-white">
                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                </button>
            </form>
            
            <div class="text-center mt-3">
                <small class="text-muted">Connexion automatique sans mot de passe</small>
            </div>
            
            <hr>
            
            <div class="text-center">
                <a href="<?= site_url('operateur') ?>" class="btn btn-outline-dark w-100">
                    <i class="fas fa-user-cog me-2"></i>Se connecter en tant qu'operateur
                </a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>