<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Money - Opérateur - <?= $titre ?? 'Dashboard' ?></title>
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
        
        .sidebar {
            background: linear-gradient(180deg, #1a237e, #0d47a1);
            min-height: 100vh;
            padding: 0;
            position: sticky;
            top: 0;
        }
        
        .sidebar-brand {
            padding: 24px 20px;
            color: #fff;
            font-size: 1.3rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-brand i { margin-right: 12px; }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 14px 24px;
            border-radius: 0;
            border-left: 3px solid transparent;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
            border-left-color: rgba(255,255,255,0.3);
        }
        
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.12);
            color: #fff;
            border-left-color: #fff;
        }
        
        .sidebar .nav-link i {
            width: 24px;
            margin-right: 12px;
            text-align: center;
        }
        
        .sidebar-footer {
            padding: 20px;
            color: rgba(255,255,255,0.4);
            font-size: 0.8rem;
            border-top: 1px solid rgba(255,255,255,0.08);
            position: absolute;
            bottom: 0;
            width: 100%;
        }
        
        .main-content {
            padding: 24px 32px;
        }
        
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 2px solid #e8e8e8;
        }
        
        .top-bar h4 {
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }
        
        .top-bar h4 i { margin-right: 12px; }
        
        .btn-logout {
            background: var(--danger);
            border: none;
            color: #fff !important;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.85rem;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .btn-logout:hover {
            background: #b71c1c;
            color: #fff;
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
        
        .btn {
            border-radius: 12px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .form-control, .form-select {
            border-radius: 12px;
            padding: 10px 16px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(26, 35, 126, 0.1);
        }
        
        .alert { border: none; border-radius: 12px; padding: 16px 20px; }
        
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
        
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                position: relative;
            }
            .sidebar-footer { position: relative; }
            .main-content { padding: 16px; }
            .stat-number { font-size: 1.6rem; }
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div class="sidebar-brand">
                    <i class="fas fa-mobile-alt"></i> Mobile Money
                    <small class="d-block text-white-50" style="font-size: 0.7rem; font-weight: 400;">Espace Opérateur</small>
                </div>
                <nav class="nav flex-column">
                    <a href="/operateur/dashboard" class="nav-link <?= strpos(current_url(), 'dashboard') !== false ? 'active' : '' ?>">
                        <i class="fas fa-chart-pie"></i> Tableau de bord
                    </a>
                    <a href="/operateur/operateurs" class="nav-link <?= strpos(current_url(), 'operateurs') !== false ? 'active' : '' ?>">
                        <i class="fas fa-building"></i> Opérateurs
                    </a>
                    <a href="/operateur/prefixes" class="nav-link <?= strpos(current_url(), 'prefixes') !== false ? 'active' : '' ?>">
                        <i class="fas fa-hashtag"></i> Préfixes
                    </a>
                    <a href="/operateur/types" class="nav-link <?= strpos(current_url(), 'types') !== false ? 'active' : '' ?>">
                        <i class="fas fa-tag"></i> Types d'opérations
                    </a>
                    <a href="/operateur/baremes" class="nav-link <?= strpos(current_url(), 'baremes') !== false ? 'active' : '' ?>">
                        <i class="fas fa-table"></i> Barèmes
                    </a>
                    <a href="/operateur/commissions" class="nav-link <?= strpos(current_url(), 'commissions') !== false ? 'active' : '' ?>">
                        <i class="fas fa-percent"></i> Commissions
                    </a>
                    <a href="/operateur/gains" class="nav-link <?= strpos(current_url(), 'gains') !== false ? 'active' : '' ?>">
                        <i class="fas fa-coins"></i> Gains
                    </a>
                    <a href="/operateur/reglements" class="nav-link <?= strpos(current_url(), 'reglements') !== false ? 'active' : '' ?>">
                        <i class="fas fa-hand-holding-usd"></i> Règlements
                    </a>
                    <a href="/operateur/clients" class="nav-link <?= strpos(current_url(), 'clients') !== false ? 'active' : '' ?>">
                        <i class="fas fa-users"></i> Clients
                    </a>
                </nav>
                <div class="sidebar-footer">
                    <i class="fas fa-copyright"></i> 2026 Mobile Money
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <div class="top-bar">
                    <h4><i class="fas fa-<?= $icon ?? 'chart-pie' ?>"></i> <?= $titre ?? 'Dashboard' ?></h4>
                    <div>
                        <span class="badge bg-success me-2">
                            <i class="fas fa-circle" style="font-size: 0.5rem;"></i> En ligne
                        </span>
                        <a href="/operateur/logout" class="btn-logout">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </a>
                    </div>
                </div>
                
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>