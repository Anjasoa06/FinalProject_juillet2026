<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Money - <?= $titre ?? 'Client' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1a237e;
            --secondary: #0d47a1;
            --success: #2e7d32;
            --warning: #e65100;
            --info: #00695c;
            --danger: #c62828;
            --light: #f5f7fa;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--light);
            min-height: 100vh;
        }
        
        .navbar-custom {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 2px 15px rgba(0,0,0,0.3);
            padding: 12px 0;
        }
        
        .navbar-custom .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            color: #fff !important;
        }
        
        .navbar-custom .navbar-brand i {
            margin-right: 10px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #fff;
        }
        
        .user-info .badge-solde {
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        
        .btn-logout {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: #fff !important;
            padding: 6px 18px;
            border-radius: 20px;
            font-size: 0.85rem;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .btn-logout:hover {
            background: rgba(255,255,255,0.25);
        }
        
        .stat-card {
            padding: 20px;
            border-radius: 16px;
            color: #fff;
            position: relative;
            overflow: hidden;
            min-height: 120px;
        }
        
        .stat-card .stat-icon {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 2.8rem;
            opacity: 0.3;
        }
        
        .stat-card .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            margin: 8px 0 4px;
        }
        
        .stat-card .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-primary { background: linear-gradient(135deg, #1a237e, #283593); }
        .stat-success { background: linear-gradient(135deg, #1b5e20, #2e7d32); }
        .stat-warning { background: linear-gradient(135deg, #e65100, #f57c00); }
        .stat-info { background: linear-gradient(135deg, #004d40, #00695c); }
        .stat-danger { background: linear-gradient(135deg, #b71c1c, #c62828); }
        .stat-purple { background: linear-gradient(135deg, #4a148c, #6a1b9a); }
        
        .btn-action {
            padding: 20px;
            border-radius: 16px;
            border: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            color: #fff;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            text-align: center;
        }
        
        .btn-action i { font-size: 2.2rem; }
        .btn-action:hover { transform: translateY(-5px); color: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        
        .btn-depot { background: linear-gradient(135deg, #1b5e20, #2e7d32); }
        .btn-retrait { background: linear-gradient(135deg, #e65100, #f57c00); }
        .btn-transfert { background: linear-gradient(135deg, #00695c, #00897b); }
        .btn-historique { background: linear-gradient(135deg, #4a148c, #6a1b9a); }
        
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }
        
        .card-header {
            border-radius: 16px 16px 0 0 !important;
            padding: 16px 24px;
            font-weight: 600;
            border: none;
        }
        
        .table thead th {
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            padding: 12px 16px;
            border: none;
        }
        
        .badge-status {
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
        }
        
        .badge-success { background: #e8f5e9; color: #1b5e20; }
        .badge-danger { background: #fce4ec; color: #b71c1c; }
        .badge-warning { background: #fff3e0; color: #e65100; }
        .badge-info { background: #e0f7fa; color: #00695c; }
        .badge-primary { background: #e8eaf6; color: #1a237e; }
        
        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(26, 35, 126, 0.1);
        }
        
        .alert { border: none; border-radius: 12px; padding: 16px 20px; }
        
        .page-title {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 24px;
        }
        
        .page-title i { margin-right: 12px; }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            display: block;
            color: #ddd;
        }
        
        .fade-in { animation: fadeIn 0.5s ease-out; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-switch .form-check-input {
            width: 50px;
            height: 26px;
        }
        
        .form-switch .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        @media (max-width: 768px) {
            .stat-number { font-size: 1.6rem; }
            .btn-action { padding: 16px; font-size: 0.95rem; }
            .btn-action i { font-size: 1.6rem; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="/dashboard">
                <i class="fas fa-mobile-alt"></i> Mobile Money
            </a>
            <div class="user-info">
                <span>
                    <i class="fas fa-user me-1"></i>
                    <?= session()->get('prenom') ?? '' ?> <?= session()->get('nom') ?? 'Client' ?>
                </span>
                <span class="badge-solde">
                    <i class="fas fa-wallet me-1"></i>
                    <?= number_format(session()->get('solde') ?? 0, 0, ',', ' ') ?> Ar
                </span>
                <a href="/logout" class="btn-logout">
                    <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-4">