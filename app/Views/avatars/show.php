<div class="container px-5 py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5 text-center">
                    <img src="<?= e($avatar['imagem_url']) ?>"
                         alt="<?= e($avatar['nome']) ?>"
                         width="180" height="180"
                         class="rounded-circle object-fit-cover mb-4">
                    <h1 class="fw-bold"><?= e($avatar['nome']) ?></h1>
                    <p class="text-muted text-break">
                        <a href="<?= e($avatar['imagem_url']) ?>"
                           target="_blank" rel="noopener noreferrer">
                            <?= e($avatar['imagem_url']) ?>
                        </a>
                    </p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
                        <a href="<?= e(url('avatar/index')) ?>" class="btn btn-outline-secondary">Voltar</a>
                        <a href="<?= e(url('avatar/edit/' . (int) $avatar['id_avatar'])) ?>"
                           class="btn btn-primary">Editar</a>
                        <form method="post"
                              action="<?= e(url('avatar/delete/' . (int) $avatar['id_avatar'])) ?>"
                              onsubmit="return confirm('Deseja realmente excluir este avatar?')">
                            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf'] ?? '') ?>">
                            <button type="submit" class="btn btn-danger">Excluir</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
