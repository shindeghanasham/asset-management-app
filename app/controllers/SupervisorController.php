<?php

require_once APP_PATH . '/controllers/BaseController.php';
require_once APP_PATH . '/models/UserModel.php';

class SupervisorController extends BaseController
{
    private UserModel $model;

    public function __construct()
    {
        Auth::requireAdmin();
        $this->model = new UserModel();
    }

    public function index(): void
    {
        $supervisors = $this->model->getAllSupervisors();
        $this->view('admin.supervisors.index', compact('supervisors') + ['title' => 'Supervisors']);
    }

    public function create(): void
    {
        $this->view('admin.supervisors.form', ['title' => 'Add Supervisor', 'supervisor' => null, 'csrf_field' => CSRF::field()]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('?page=supervisors');
        CSRF::check();

        $data   = $this->collectData();
        $errors = $this->validate($data, true);

        if ($this->model->emailExists($data['email'])) {
            $errors[] = 'Email already in use.';
        }

        if (!empty($errors)) {
            $this->view('admin.supervisors.form', ['title' => 'Add Supervisor', 'supervisor' => $data, 'errors' => $errors, 'csrf_field' => CSRF::field()]);
            return;
        }

        $id = $this->model->createSupervisor($data);
        logActivity('CREATE', 'supervisors', "Added supervisor: {$data['name']}");
        notify($id, 'Welcome!', 'Your account has been created. Welcome to the system.', 'success');
        $this->redirectWith('?page=supervisors', 'success', 'Supervisor added successfully!');
    }

    public function edit(?int $id): void
    {
        $supervisor = $this->model->findById($id);
        if (!$supervisor) $this->redirectWith('?page=supervisors', 'error', 'Supervisor not found.');
        $this->view('admin.supervisors.form', ['title' => 'Edit Supervisor', 'supervisor' => $supervisor, 'csrf_field' => CSRF::field()]);
    }

    public function update(?int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('?page=supervisors');
        CSRF::check();

        $supervisor = $this->model->findById($id);
        if (!$supervisor) $this->redirectWith('?page=supervisors', 'error', 'Supervisor not found.');

        $data   = $this->collectData();
        $errors = $this->validate($data, false);

        if ($this->model->emailExists($data['email'], $id)) {
            $errors[] = 'Email already in use.';
        }

        if (!empty($errors)) {
            $this->view('admin.supervisors.form', ['title' => 'Edit Supervisor', 'supervisor' => array_merge($supervisor, $data), 'errors' => $errors, 'csrf_field' => CSRF::field()]);
            return;
        }

        $this->model->updateSupervisor($id, $data);
        logActivity('UPDATE', 'supervisors', "Updated supervisor: {$data['name']}");
        $this->redirectWith('?page=supervisors', 'success', 'Supervisor updated successfully!');
    }

    public function delete(?int $id): void
    {
        CSRF::check();
        $supervisor = $this->model->findById($id);
        if (!$supervisor) {
            jsonResponse(['success' => false, 'message' => 'Not found.'], 404);
        }
        if (!$this->model->deleteSupervisor($id)) {
            jsonResponse(['success' => false, 'message' => 'Cannot delete: supervisor has active assignments.']);
        }
        logActivity('DELETE', 'supervisors', "Deleted supervisor: {$supervisor['name']}");
        jsonResponse(['success' => true, 'message' => 'Supervisor deleted.']);
    }

    private function collectData(): array
    {
        return [
            'name'        => sanitize($_POST['name']        ?? ''),
            'email'       => sanitize($_POST['email']       ?? ''),
            'phone'       => sanitize($_POST['phone']       ?? ''),
            'password'    => $_POST['password']             ?? '',
            'employee_id' => sanitize($_POST['employee_id'] ?? ''),
            'department'  => sanitize($_POST['department']  ?? ''),
            'designation' => sanitize($_POST['designation'] ?? ''),
            'location'    => sanitize($_POST['location']    ?? ''),
            'is_active'   => isset($_POST['is_active']) ? 1 : 0,
        ];
    }

    private function validate(array $data, bool $requirePassword): array
    {
        $errors = [];
        if (empty($data['name']))        $errors[] = 'Name is required.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
        if (empty($data['employee_id'])) $errors[] = 'Employee ID is required.';
        if ($requirePassword && strlen($data['password']) < 8) $errors[] = 'Password must be at least 8 characters.';
        return $errors;
    }
}