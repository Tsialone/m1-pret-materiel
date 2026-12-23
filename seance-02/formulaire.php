<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <title>Nouveau prêt | Prêt de matériel</title>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg border-bottom">
    <div class="container-fluid">
        <a class="navbar-brand text-muted" href="index.php"><h1 class="mb-0">Prêt de matériel</h1></a>
        <div class="d-flex align-items-center gap-2 order-lg-last ms-lg-3">
            <button
                    id="themeToggle"
                    type="button"
                    aria-label="Changer le thème"
                    class="btn border rounded-circle d-flex align-items-center justify-content-center"
                    style="width: 40px; height: 40px">
                <i class="bi bi-sun"></i>
            </button>
            <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarToggleExternalContent"
                    aria-expanded="false"
                    aria-controls="navbarToggleExternalContent"
                    aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="navbarToggleExternalContent">
            <ul class="navbar-nav ms-auto text-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="liste.php">Équipements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container">
    <h2 class="h1 p-2">Nouveau prêt</h2>
    <form action="#" method="post" class="">
        <div class="form-group mb-3">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control" id="emprunteur" name="nom_emprunteur" required>
        </div>
        <div class="form-group mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input class="form-control" type="email" id="email" name="email" required>
        </div>
        <div class="form-group mb-3">
            <label class="form-label" for="equipement">Équipement</label>
            <select id="equipement" class="form-control" name="equipement">
                <option value="VP-001">Vidéoprojecteur</option>
                <option value="VP-002">PS5 PRO</option>
                <option value="VP-004">RTX-5090</option>
                <option value="VP-005">SAMSUNG TV</option>
            </select>
        </div>
        <div class="row row-cols-md-2 mb-3">
            <div class="form-group">
                <label class="form-label" for="date_sortie">Date de sortie</label>
                <input class="form-control" type="date" id="date_sortie" name="date_sortie" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="date_retour">Retour prévu</label>
                <input class="form-control" type="date" id="date_retour" name="date_retour" required>
            </div>
        </div>

        <div class="form-group mb-3">
            <label class="form-label" for="remarques">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
        </div>
        <div  class="form-group mb-3 text-end">
            <button type="submit" class="btn bg-success text-white w-100">Enregistrer le prêt</button>
        </div>
    </form>
</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
<footer class="blockquote-footer mt-auto text-center">
    <p>© 2026 ITUniversity</p>
</footer>
<script>
    const html = document.documentElement;
    const toggleBtn = document.getElementById('themeToggle');

    toggleBtn.addEventListener('click', () => {
        const currentTheme = html.getAttribute('data-bs-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', newTheme);
    });
</script>
</body>

</html>