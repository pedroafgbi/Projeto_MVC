<section class="py-5">
    <div class="container px-5">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <h1 class="fw-bolder mb-1"><?= e(trim($user['name'] . ' ' . ($user['last_name'] ?? ''))) ?></h1>
                <p class="lead fw-normal text-muted mb-0"><?= e($title) ?></p>
            </div>
            <?php if ($canEdit): ?>
                <a href="<?= e(url('user/edit/' . (int) $user['id_user'])) ?>"
                   class="btn btn-primary">
                    <?= $isOwnProfile ? 'Alterar meus dados' : 'Editar usuário' ?>
                </a>
            <?php endif; ?>
        </div>

        <div class="card shadow border-0 rounded-3">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <?php if (!empty($user['avatar_url'])): ?>
                        <img src="<?= e($user['avatar_url']) ?>"
                             alt="<?= e($user['avatar_name'] ?? 'Avatar') ?>"
                             width="88" height="88"
                             class="rounded-circle object-fit-cover">
                    <?php else: ?>
                        <i class="bi bi-person-circle fs-1 text-secondary" aria-hidden="true"></i>
                    <?php endif; ?>
                    <div>
                        <h2 class="h4 mb-1"><?= e(trim($user['name'] . ' ' . ($user['last_name'] ?? ''))) ?></h2>
                        <?php if ((int) $user['active'] !== 1): ?>
                            <span class="badge bg-secondary">Inativo</span>
                        <?php endif; ?>
                    </div>
                </div>

                <dl class="row mb-0">
                    <dt class="col-sm-4">E-mail</dt>
                    <dd class="col-sm-8"><?= e($user['email']) ?></dd>
                    <dt class="col-sm-4">CPF</dt>
                    <dd class="col-sm-8"><?= e(format_cpf($user['cpf'] ?? '')) ?></dd>
                    <dt class="col-sm-4">Data de nascimento</dt>
                    <dd class="col-sm-8">
                        <?= !empty($user['birth_date']) && $user['birth_date'] !== '0000-00-00'
                            ? e(date('d/m/Y', strtotime($user['birth_date'])))
                            : '&mdash;' ?>
                    </dd>
                </dl>

                <hr class="my-4">
                <a href="<?= e(url('user/index')) ?>" class="btn btn-outline-secondary">
                    Voltar para usuários
                </a>
            </div>
        </div>
    </div>
</section>
