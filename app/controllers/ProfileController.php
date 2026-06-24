<?php

require_once APP_PATH . '/controllers/BaseController.php';
require_once APP_PATH . '/models/UserModel.php';

class ProfileController extends BaseController
{
    private UserModel $model;

    public function __construct()
    {
        Auth::requireLogin();
        $this->model = new UserModel();
    }

    public function index(): void
    {
        $user = $this->model->findById(Auth::id());
        $this->view('partials.profile', compact('user') + ['title' => 'My Profile', 'csrf_field' => CSRF::field()]);
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('?page=profile');
        CSRF::check();

        $data = [
            'name'     => sanitize($_POST['name']  ?? ''),
            'phone'    => sanitize($_POST['phone'] ?? ''),
            'password' => $_POST['new_password'] ?? '',
        ];

        $errors = [];
        if (empty($data['name'])) $errors[] = 'Name is required.';

        $currentPassword = $_POST['current_password'] ?? '';
        $user = $this->model->findById(Auth::id());

        if (!empty($data['password'])) {
            if (!password_verify($currentPassword, $user['password'])) {
                $errors[] = 'Current password is incorrect.';
            } elseif (strlen($data['password']) < 8) {
                $errors[] = 'New password must be at least 8 characters.';
            }
        } else {
            $data['password'] = '';
        }

        if (!empty($errors)) {
            $this->view('partials.profile', compact('user', 'errors') + ['title' => 'My Profile', 'csrf_field' => CSRF::field()]);
            return;
        }

        $this->model->updateProfile(Auth::id(), $data);
        // Update session name
        Session::set('user_name', $data['name']);
        logActivity('UPDATE', 'profile', 'Profile updated');
        $this->redirectWith('?page=profile', 'success', 'Profile updated successfully.');
    }
}