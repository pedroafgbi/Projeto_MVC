<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= e($title ?? 'EcoMente') ?></title>

    <link rel="icon" href="<?= e(asset('img/ecomente-logo.svg')) ?>">
    <!-- Bootstrap Icons (CDN, como no template original) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Tema Modern Business (Start Bootstrap): já inclui o Bootstrap -->
    <link rel="stylesheet" href="<?= e(asset('css/styles.css')) ?>">
    <!-- Ajustes do projeto: sempre depois do tema -->
    <link rel="stylesheet" href="<?= e(asset('css/estilo.css')) ?>">
</head>

<body class="d-flex flex-column h-100">
    <main class="flex-shrink-0">
        <!-- Navegação -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container px-5">
                <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('home/index')) ?>">
                    <img src="<?= e(asset('img/ecomente-logo.svg')) ?>" alt="Logo EcoMente" width="32" height="32">
                    EcoMente
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Alternar menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <?php if (
                            !empty($_SESSION['user_id']) &&
                            \App\Models\User::isAdmin((int) $_SESSION['user_id'])
                        ): ?>

                            <li class="nav-item">
                                <a class="nav-link" href="<?= e(url('quiz/index')) ?>">
                                    <i class="bi bi-gear"></i>
                                    Gerenciar quizzes
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= e(url('avatar/index')) ?>">
                                    <i class="bi bi-person-circle"></i>
                                    Gerenciar avatares
                                </a>
                            </li>

                        <?php endif; ?>
                        <?php if (!empty($_SESSION['user_id'])): ?>
                            <li class="nav-item">
                                <a class="btn btn-success btn-sm my-1 ms-lg-2"
                                   href="<?= e(url('home/index#quizzes')) ?>">
                                    <i class="bi bi-patch-question"></i>
                                    Quizzes
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="<?= e(url('home/index')) ?>">Início</a>
                        </li>
                        <?php if (!empty($_SESSION['user_id'])): ?>
                            <li class="nav-item">
                                <a class="btn btn-outline-light btn-sm my-1 ms-lg-2"
                                   href="<?= e(url('user/index')) ?>">
                                    <i class="bi bi-people"></i>
                                    Usuários
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                    <?php if (!empty($_SESSION['user_id'])): ?>
                        <?php $navAvatar = \App\Models\User::avatar((int) $_SESSION['user_id']); ?>
                        <a class="nav-link text-white ms-lg-3 d-flex align-items-center"
                           href="<?= e(url('user/profile')) ?>"
                           aria-label="Meu perfil" title="Meu perfil">
                            <?php if ($navAvatar): ?>
                                <img src="<?= e($navAvatar['imagem_url']) ?>"
                                     alt="<?= e($navAvatar['nome']) ?>"
                                     width="36" height="36"
                                     class="rounded-circle object-fit-cover">
                            <?php else: ?>
                                <i class="bi bi-person-circle fs-4" aria-hidden="true"></i>
                            <?php endif; ?>
                        </a>
                    <?php else: ?>
                        <a class="nav-link text-white ms-lg-3" href="<?= e(url('auth/login')) ?>">Entrar</a>
                        <a class="btn btn-primary btn-sm ms-lg-3" href="<?= e(url('user/create')) ?>">Cadastre-se</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>

        <!-- Conteúdo da view (já escapado dentro dela) -->
        <?= $content ?>
    </main>

    <!-- Rodapé -->
    <footer class="bg-dark py-4 mt-auto">
        <div class="container px-5">
            <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                <div class="col-auto">
                    <div class="small m-0 text-white">Todos os direitos assegurados &copy; <?= date('Y') ?></div>
                </div>
                <div class="col-auto">
                    <span class="small text-white-50">Programação de Sistemas para Web I</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="<?= e(asset('js/bootstrap.bundle.min.js')) ?>"></script>
</body>

</html>