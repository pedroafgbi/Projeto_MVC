<div class="container px-5 py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <h1 class="fw-bold mb-2"><?= e($title) ?></h1>
                    <p class="text-muted mb-4">Informe um nome e a URL pública da imagem do avatar.</p>

                    <form method="post" action="<?= e(url($action)) ?>">
                        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf'] ?? '') ?>">

                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome do avatar</label>
                            <input id="nome" name="nome" type="text" required maxlength="100"
                                   value="<?= e($old['nome'] ?? '') ?>"
                                   class="form-control<?= isset($errors['nome']) ? ' is-invalid' : '' ?>">
                            <?php if (isset($errors['nome'])): ?>
                                <div class="invalid-feedback"><?= e($errors['nome']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label for="imagem_url" class="form-label">URL da imagem</label>
                            <input id="imagem_url" name="imagem_url" type="url" required maxlength="255"
                                   placeholder="https://exemplo.com/imagem.png"
                                   value="<?= e($old['imagem_url'] ?? '') ?>"
                                   class="form-control<?= isset($errors['imagem_url']) ? ' is-invalid' : '' ?>">
                            <?php if (isset($errors['imagem_url'])): ?>
                                <div class="invalid-feedback"><?= e($errors['imagem_url']) ?></div>
                            <?php else: ?>
                                <div class="form-text">Use uma URL pública iniciada por http:// ou https://.</div>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="<?= e(url('avatar/index')) ?>" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-success">
                                <?= $editing ? 'Salvar alterações' : 'Cadastrar avatar' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
