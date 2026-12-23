<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <title>Équipements | Prêt de matériel</title>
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
                    <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container">
    <div class="d-flex align-items-center">
        <a href="liste.php">
        <span
                class="badge bg-primary rounded-circle col-1  text d-flex align-items-center justify-content-center"
                style="width: 30px; height: 30px"
        >

           <i class="bi bi-arrow-left m-0 fs-5"></i>

        </span>
        </a>
        <h2 class="h1 p-2">Retour à la liste</h2>
    </div>
    <div class="card">
        <div class="card-body border border-1 mb-3 w-100">
            <p class="w-100" > <b>VP-001</b>  · Vidéoprojecteur <span  class="badge bg-success">Disponible</span></p>
            <p> <b>Salle B12</b>  · acheté en 2023 </p>
            <button class="btn btn-success ms-auto" >Emprunter</button>
        </div>
        <div class="mb-3">
            Historique des prêts
            <ul>
                <li> <b>Rakoto</b>  · 12/11 → 14/11</li>
                <li> <b>Rasoa</b>  · 03/11 → 05/11</li>

            </ul>
        </div>
    </div>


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