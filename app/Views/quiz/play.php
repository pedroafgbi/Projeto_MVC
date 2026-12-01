<section class="quiz-page py-5">
    <div class="container px-3 px-md-5">
        <a href="<?= e(url('home/index#quizzes')) ?>"
           class="quiz-back-link text-decoration-none d-inline-flex align-items-center gap-2 mb-4">
            <i class="bi bi-arrow-left"></i>
            Voltar aos quizzes
        </a>

        <article class="card quiz-experience quiz-card border-0 shadow-lg">
            <header class="quiz-banner">
                <span class="quiz-kicker">
                    <i class="bi bi-stars"></i>
                    Desafio de conhecimento
                </span>
                <h1 class="display-6 fw-bold mt-3 mb-2"><?= e($quiz['titulo']) ?></h1>
                <?php if (!empty($quiz['descricao'])): ?>
                    <p class="mb-0"><?= e($quiz['descricao']) ?></p>
                <?php else: ?>
                    <p class="mb-0">Responda às perguntas e veja quantas você consegue acertar.</p>
                <?php endif; ?>
            </header>

            <?php if (empty($quiz['perguntas'])): ?>
                <div class="card-body p-4 p-md-5">
                    <div class="alert alert-info mb-0">Este quiz ainda não tem perguntas.</div>
                </div>
            <?php else: ?>
                <div class="quiz-panel quiz-play-area">
                    <?php $questionCount = count($quiz['perguntas']); ?>
                    <div class="quiz-intro">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge rounded-pill quiz-detail-badge">
                                <i class="bi bi-question-circle me-1"></i>
                                <?= $questionCount ?>
                                <?= $questionCount === 1 ? 'pergunta' : 'perguntas' ?>
                            </span>
                            <span class="badge rounded-pill quiz-detail-badge">
                                <i class="bi bi-infinity me-1"></i>
                                No seu ritmo
                            </span>
                        </div>
                        <h2 class="h3 fw-bold">Pronto para começar?</h2>
                        <p class="text-muted mb-4">
                            Leia cada pergunta com atenção. Você verá o resultado ao final.
                        </p>
                        <button type="button" class="btn btn-primary btn-lg quiz-start">
                            <i class="bi bi-play-fill me-1"></i>
                            Começar quiz
                        </button>
                    </div>

                    <div class="quiz-play" hidden>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="quiz-progress text-muted mb-0" aria-live="polite"></p>
                            <span class="small text-muted">Seu progresso</span>
                        </div>
                        <div class="progress quiz-progress-track mb-4"
                             role="progressbar"
                             aria-label="Progresso do quiz"
                             aria-valuemin="0"
                             aria-valuemax="100">
                            <div class="progress-bar quiz-progress-bar" style="width: 0%"></div>
                        </div>

                        <ol class="quiz-questions list-unstyled mb-4">
                            <?php foreach ($quiz['perguntas'] as $index => $pergunta): ?>
                                <li class="quiz-question" <?= $index === 0 ? '' : 'hidden' ?>>
                                    <fieldset class="border-0 p-0 m-0">
                                        <legend class="quiz-question-title h3 fw-bold mb-4">
                                            <?= e($pergunta['enunciado']) ?>
                                        </legend>
                                        <div class="quiz-answer-list">
                                            <?php foreach ($pergunta['alternativas'] as $alternativeIndex => $alternative): ?>
                                                <label class="quiz-answer-option">
                                                    <input class="form-check-input"
                                                           type="radio"
                                                           name="quiz-<?= (int) $quiz['id_quiz'] ?>-question-<?= $index ?>"
                                                           data-correct="<?= !empty($alternative['correta']) ? '1' : '0' ?>">
                                                    <span><?= e($alternative['texto']) ?></span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </fieldset>
                                </li>
                            <?php endforeach; ?>
                        </ol>

                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                            <p class="quiz-feedback mb-0" aria-live="polite"></p>
                            <button type="button" class="btn btn-success btn-lg quiz-next" disabled>
                                Responder
                            </button>
                        </div>
                    </div>

                    <div class="quiz-result text-center py-4" aria-live="polite" hidden>
                        <div class="quiz-result-icon mb-3">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <h2 class="h3 fw-bold">Quiz finalizado!</h2>
                        <p class="quiz-score fs-5 text-muted"></p>
                        <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                            <button type="button" class="btn btn-outline-primary quiz-restart">
                                <i class="bi bi-arrow-repeat me-1"></i>
                                Refazer quiz
                            </button>
                            <a href="<?= e(url('home/index#quizzes')) ?>" class="btn btn-primary">
                                Ver outros quizzes
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </article>
    </div>
</section>

<?php if (!empty($quiz['perguntas'])): ?>
    <script src="<?= e(asset('js/quiz.js')) ?>" defer></script>
<?php endif; ?>
