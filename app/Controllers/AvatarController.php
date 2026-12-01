<?php
namespace App\Controllers;

use App\Models\Avatar;
use App\Models\User;

class AvatarController
{
    public function index(): void
    {
        $this->verificarAdmin();

        $this->render('avatars/index', [
            'title' => 'Gerenciar avatares',
            'avatars' => Avatar::all(),
            'flash' => $this->takeFlash(),
        ]);
    }

    public function show(string $id = ''): void
    {
        $this->verificarAdmin();
        $avatar = $this->findOr404($id);

        $this->render('avatars/show', [
            'title' => 'Visualizar avatar',
            'avatar' => $avatar,
        ]);
    }

    public function create(): void
    {
        $this->verificarAdmin();
        $this->renderForm([], []);
    }

    public function store(): void
    {
        $this->verificarAdmin();
        $this->requirePost();
        $this->checkCsrf();

        $input = $this->readInput();
        $errors = $this->validate($input);

        if ($errors) {
            http_response_code(422);
            $this->renderForm($input, $errors);
            return;
        }

        Avatar::create($input['nome'], $input['imagem_url']);
        $this->flash('Avatar cadastrado com sucesso.');
        $this->redirect('avatar/index');
    }

    public function edit(string $id = ''): void
    {
        $this->verificarAdmin();
        $avatar = $this->findOr404($id);

        $this->renderForm([
            'nome' => $avatar['nome'],
            'imagem_url' => $avatar['imagem_url'],
        ], [], $avatar);
    }

    public function update(string $id = ''): void
    {
        $this->verificarAdmin();
        $this->requirePost();
        $this->checkCsrf();

        $avatar = $this->findOr404($id);
        $input = $this->readInput();
        $errors = $this->validate($input);

        if ($errors) {
            http_response_code(422);
            $this->renderForm($input, $errors, $avatar);
            return;
        }

        Avatar::update((int) $avatar['id_avatar'], $input['nome'], $input['imagem_url']);
        $this->flash('Avatar atualizado com sucesso.');
        $this->redirect('avatar/index');
    }

    public function delete(string $id = ''): void
    {
        $this->verificarAdmin();
        $this->requirePost();
        $this->checkCsrf();

        $avatar = $this->findOr404($id);
        Avatar::delete((int) $avatar['id_avatar']);

        $this->flash('Avatar excluído com sucesso.');
        $this->redirect('avatar/index');
    }

    private function verificarAdmin(): void
    {
        $userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$userId || !User::isAdmin((int) $userId)) {
            http_response_code(403);
            exit('Acesso permitido somente ao administrador.');
        }
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }
    }

    private function checkCsrf(): void
    {
        $token = $_POST['csrf'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(403);
            exit('Token de segurança inválido.');
        }
    }

    private function findOr404(string $id): array
    {
        $avatar = Avatar::find((int) $id);
        if (!$avatar) {
            http_response_code(404);
            exit('Avatar não encontrado.');
        }

        return $avatar;
    }

    private function readInput(): array
    {
        $name = $_POST['nome'] ?? '';
        $imageUrl = $_POST['imagem_url'] ?? '';

        return [
            'nome' => is_string($name) ? trim($name) : '',
            'imagem_url' => is_string($imageUrl) ? trim($imageUrl) : '',
        ];
    }

    private function validate(array $input): array
    {
        $errors = [];
        if ($input['nome'] === '') {
            $errors['nome'] = 'Informe o nome do avatar.';
        } elseif (mb_strlen($input['nome']) > 100) {
            $errors['nome'] = 'O nome deve ter no máximo 100 caracteres.';
        }

        $url = $input['imagem_url'];
        $scheme = parse_url($url, PHP_URL_SCHEME);
        if (
            $url === '' ||
            mb_strlen($url) > 255 ||
            filter_var($url, FILTER_VALIDATE_URL) === false ||
            !in_array(strtolower((string) $scheme), ['http', 'https'], true)
        ) {
            $errors['imagem_url'] = 'Informe uma URL válida de imagem iniciada por http:// ou https://.';
        }

        return $errors;
    }

    private function renderForm(array $old, array $errors, ?array $editing = null): void
    {
        $this->render('avatars/form', [
            'title' => $editing ? 'Editar avatar' : 'Novo avatar',
            'old' => $old,
            'errors' => $errors,
            'editing' => $editing !== null,
            'action' => $editing
                ? 'avatar/update/' . (int) $editing['id_avatar']
                : 'avatar/store',
        ]);
    }

    private function flash(string $message): void
    {
        $_SESSION['flash'] = $message;
    }

    private function takeFlash(): ?string
    {
        $message = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return $message;
    }

    private function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    private function render(string $view, array $data = []): void
    {
        $base = __DIR__ . '/../Views/';
        $renderFile = static function (string $__file, array $__data): string {
            extract($__data, EXTR_SKIP);
            ob_start();
            require $__file;
            return ob_get_clean();
        };

        $content = $renderFile($base . $view . '.php', $data);
        echo $renderFile($base . 'layouts/home.php', $data + ['content' => $content]);
    }
}
