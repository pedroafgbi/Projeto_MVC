<div class="container px-5 py-5">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Gerenciar avatares</h1>
            <p class="text-muted mb-0">Cadastre imagens para utilizar como avatares.</p>
        </div>
        <a href="<?= e(url('avatar/create')) ?>" class="btn btn-success">
            <i class="bi bi-plus-circle"></i>
            Novo avatar
        </a>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="alert alert-success" role="alert"><?= e($flash) ?></div>
    <?php endif; ?>

    <?php if (!$avatars): ?>
        <div class="alert alert-info">Nenhum avatar cadastrado.</div>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Imagem</th>
                            <th>Nome</th>
                            <th>URL da imagem</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($avatars as $avatar): ?>
                        <?php $avatarId = (int) $avatar['id_avatar']; ?>
                        <tr>
                            <td class="ps-4">
                                <img src="<?= e($avatar['imagem_url']) ?>"
                                     alt="<?= e($avatar['nome']) ?>"
                                     width="64" height="64"
                                     class="rounded-circle object-fit-cover">
                            </td>
                            <td>
                                <a class="fw-bold text-decoration-none"
                                   href="<?= e(url('avatar/show/' . $avatarId)) ?>">
                                    <?= e($avatar['nome']) ?>
                                </a>
                            </td>
                            <td class="text-break">
                                <a href="<?= e($avatar['imagem_url']) ?>"
                                   target="_blank" rel="noopener noreferrer">
                                    <?= e($avatar['imagem_url']) ?>
                                </a>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="<?= e(url('avatar/show/' . $avatarId)) ?>"
                                       class="btn btn-sm btn-outline-secondary">Ver</a>
                                    <a href="<?= e(url('avatar/edit/' . $avatarId)) ?>"
                                       class="btn btn-sm btn-primary">Editar</a>
                                    <form method="post"
                                          action="<?= e(url('avatar/delete/' . $avatarId)) ?>"
                                          onsubmit="return confirm('Deseja realmente excluir este avatar?')">
                                        <input type="hidden" name="csrf"
                                               value="<?= e($_SESSION['csrf'] ?? '') ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
