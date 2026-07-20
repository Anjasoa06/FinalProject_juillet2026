<!DOCTYPE html>
<html>
<head>
    <title>Opérateur - Préfixes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/operateur/dashboard"><i class="fas fa-arrow-left me-2"></i>Retour</a>
            <span class="navbar-text text-white">Gestion des Préfixes</span>
            <a href="/operateur/logout" class="btn btn-danger btn-sm">Déconnexion</a>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5>Ajouter un préfixe</h5>
            </div>
            <div class="card-body">
                <form action="/operateur/prefixes/store" method="post" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-md-4">
                        <input type="text" name="prefixe" class="form-control" placeholder="034" maxlength="3" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5>Liste des préfixes</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Préfixe</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($prefixes as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><strong><?= $p['prefixe'] ?></strong></td>
                            <td>
                                <a href="/operateur/prefixes/delete/<?= $p['id'] ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Supprimer ce préfixe ?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>