<section class="py-5">
    <div class="container px-5">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <h1 class="fw-bolder mb-1">Meu perfil</h1>
                <p class="lead fw-normal text-muted mb-0">Suas informações de cadastro</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= e(url('user/edit/' . (int) $user['id_user'])) ?>"
                   class="btn btn-primary">Alterar dados</a>
                <form method="post" action="<?= e(url('auth/logout')) ?>">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <button type="submit" class="btn btn-outline-secondary">Sair</button>
                </form>
            </div>
        </div>

        <?php if (!empty($flash)): ?>
            <div class="alert alert-success" role="alert"><?= e($flash) ?></div>
        <?php endif; ?>

        <div class="card shadow border-0 rounded-3">
            <div class="card-body p-4 p-md-5">
                <div class="mb-4">
                    <h2 class="h5 fw-bold">Meu avatar</h2>
                    <?php if (!empty($user['id_avatar']) && !empty($user['avatar_url'])): ?>
                        <img src="<?= e($user['avatar_url']) ?>"
                             alt="<?= e($user['avatar_name'] ?? 'Avatar atual') ?>"
                             width="96" height="96"
                             class="rounded-circle object-fit-cover mb-3">
                    <?php else: ?>
                        <p class="text-muted">Você ainda não escolheu um avatar.</p>
                    <?php endif; ?>

                    <?php if (!empty($errors['avatar'])): ?>
                        <div class="alert alert-danger" role="alert"><?= e($errors['avatar']) ?></div>
                    <?php endif; ?>

                    <?php if ($avatars): ?>
                        <form method="post" action="<?= e(url('user/updateAvatar')) ?>">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <div class="row g-3 mb-3">
                                <div class="col-6 col-md-4 col-lg-3">
                                    <label class="card h-100 p-3 text-center">
                                        <input class="form-check-input mx-auto mb-2"
                                               type="radio" name="id_avatar" value=""
                                               <?= empty($user['id_avatar']) ? 'checked' : '' ?>>
                                        <i class="bi bi-person-circle fs-2 text-secondary"></i>
                                        <span class="small mt-2">Sem avatar</span>
                                    </label>
                                </div>
                                <?php foreach ($avatars as $avatar): ?>
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <label class="card h-100 p-3 text-center">
                                            <input class="form-check-input mx-auto mb-2"
                                                   type="radio" name="id_avatar"
                                                   value="<?= (int) $avatar['id_avatar'] ?>"
                                                   <?= (int) ($user['id_avatar'] ?? 0) === (int) $avatar['id_avatar']
                                                       ? 'checked'
                                                       : '' ?>>
                                            <img src="<?= e($avatar['imagem_url']) ?>"
                                                 alt="<?= e($avatar['nome']) ?>"
                                                 width="72" height="72"
                                                 class="rounded-circle object-fit-cover mx-auto">
                                            <span class="small mt-2"><?= e($avatar['nome']) ?></span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="submit" class="btn btn-success">Salvar avatar</button>
                        </form>
                    <?php else: ?>
                        <p class="text-muted mb-0">Ainda não há avatares disponíveis para escolher.</p>
                    <?php endif; ?>
                </div>
                <hr class="my-4">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nome</dt>
                    <dd class="col-sm-8"><?= e($user['name']) ?></dd>
                    <dt class="col-sm-4">Sobrenome</dt>
                    <dd class="col-sm-8"><?= e($user['last_name']) ?></dd>
                    <dt class="col-sm-4">E-mail</dt>
                    <dd class="col-sm-8"><?= e($user['email']) ?></dd>
                    <dt class="col-sm-4">CPF</dt>
                    <dd class="col-sm-8"><?= e(format_cpf($user['cpf'])) ?></dd>
                    <dt class="col-sm-4">Data de nascimento</dt>
                    <dd class="col-sm-8">
                        <?= !empty($user['birth_date']) && $user['birth_date'] !== '0000-00-00'
                            ? e(date('d/m/Y', strtotime($user['birth_date'])))
                            : '&mdash;' ?>
                    </dd>
                </dl>
                <hr class="my-4">
                <form method="post" action="<?= e(url('user/deleteAccount')) ?>"
                      onsubmit="return confirm('Excluir sua conta permanentemente? Esta ação não pode ser desfeita.');">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <button type="submit" class="btn btn-outline-danger">Excluir minha conta</button>
                </form>
            </div>
        </div>
    </div>
</section>
