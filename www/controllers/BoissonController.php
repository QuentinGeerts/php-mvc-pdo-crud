<?php

require_once BASE_PATH . '/models/Boisson.php';

/**
 * Contrôleur BoissonController
 *
 * Reçoit les requêtes HTTP du front controller (index.php),
 * délègue la logique métier au Model et charge la View appropriée.
 *
 * Actions disponibles :
 *   index()   → affiche la liste
 *   create()  → affiche le formulaire d'ajout
 *   store()   → traite le POST d'ajout
 *   edit()    → affiche le formulaire de modification
 *   update()  → traite le POST de modification
 *   delete()  → traite le POST de suppression
 */
class BoissonController
{
    private Boisson $model;

    public function __construct()
    {
        $this->model = new Boisson();
    }

    // ------------------------------------------------------------------ READ

    public function index(): void
    {
        $boissons = $this->model->findAll();
        $this->render('boissons/index', compact('boissons'));
    }

    // ----------------------------------------------------------------- CREATE

    public function create(): void
    {
        $this->render('boissons/create');
    }

    public function store(): void
    {
        $errors   = [];
        $name     = trim($_POST['name']     ?? '');
        $price    = $_POST['price']         ?? '';
        $quantity = $_POST['quantity']      ?? '';

        // Validation
        if ($name === '') {
            $errors['name'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Le nom ne doit pas dépasser 100 caractères.';
        }

        if (!is_numeric($price) || (float)$price < 0) {
            $errors['price'] = 'Le prix doit être un nombre positif.';
        }

        if (!ctype_digit((string)$quantity) || (int)$quantity < 0) {
            $errors['quantity'] = 'La quantité doit être un entier positif.';
        }

        if (!empty($errors)) {
            // On réaffiche le formulaire avec les erreurs
            $old = compact('name', 'price', 'quantity');
            $this->render('boissons/create', compact('errors', 'old'));
            return;
        }

        $this->model->create($name, (float)$price, (int)$quantity);
        $this->redirect('index', 'Boisson ajoutée avec succès.');
    }

    // ----------------------------------------------------------------- UPDATE

    public function edit(): void
    {
        $boisson = $this->findOrRedirect((int)($_GET['id'] ?? 0));
        $this->render('boissons/edit', compact('boisson'));
    }

    public function update(): void
    {
        $id       = (int)($_POST['id']       ?? 0);
        $name     = trim($_POST['name']      ?? '');
        $price    = $_POST['price']          ?? '';
        $quantity = $_POST['quantity']       ?? '';

        $errors = [];

        $boisson = $this->model->findById($id);
        if (!$boisson) {
            $this->redirect('index', null, 'Boisson introuvable.');
            return;
        }

        if ($name === '') {
            $errors['name'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Le nom ne doit pas dépasser 100 caractères.';
        }

        if (!is_numeric($price) || (float)$price < 0) {
            $errors['price'] = 'Le prix doit être un nombre positif.';
        }

        if (!ctype_digit((string)$quantity) || (int)$quantity < 0) {
            $errors['quantity'] = 'La quantité doit être un entier positif.';
        }

        if (!empty($errors)) {
            $old = compact('name', 'price', 'quantity');
            $this->render('boissons/edit', compact('boisson', 'errors', 'old'));
            return;
        }

        $this->model->update($id, $name, (float)$price, (int)$quantity);
        $this->redirect('index', 'Boisson mise à jour avec succès.');
    }

    // ----------------------------------------------------------------- DELETE

    public function delete(): void
    {
        $id = (int)($_POST['id'] ?? 0);

        if (!$this->model->findById($id)) {
            $this->redirect('index', null, 'Boisson introuvable.');
            return;
        }

        $this->model->delete($id);
        $this->redirect('index', 'Boisson supprimée avec succès.');
    }

    // ------------------------------------------------------------ Helpers

    /**
     * Charge une vue depuis views/{$view}.php en lui passant des variables.
     */
    private function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . "/views/{$view}.php";
        require BASE_PATH . '/views/layout/footer.php';
    }

    /**
     * Redirige vers une action avec un message flash facultatif.
     */
    private function redirect(string $action, ?string $success = null, ?string $error = null): void
    {
        $params = ['action' => $action];
        if ($success !== null) {
            $params['flash']      = $success;
            $params['flash_type'] = 'success';
        }
        if ($error !== null) {
            $params['flash']      = $error;
            $params['flash_type'] = 'error';
        }

        header('Location: index.php?' . http_build_query($params));
        exit;
    }

    /**
     * Récupère une boisson ou redirige si introuvable.
     */
    private function findOrRedirect(int $id): array
    {
        $boisson = $this->model->findById($id);
        if (!$boisson) {
            $this->redirect('index', null, 'Boisson introuvable.');
        }
        return $boisson;
    }
}
