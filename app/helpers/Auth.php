<?php
/**
 * Authentication Helper
 */

class Auth
{
    /** Check if a user is logged in */
    public static function check(): bool
    {
        return Session::has('user_id');
    }

    /** Require login; redirect to login page if not authenticated */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect('?page=auth&action=login');
        }
    }

    /** Require admin role */
    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (self::role() !== 'admin') {
            Session::flash('error', 'Access denied. Admin only.');
            redirect('?page=dashboard');
        }
    }

    /** Require supervisor role */
    public static function requireSupervisor(): void
    {
        self::requireLogin();
        if (self::role() !== 'supervisor') {
            Session::flash('error', 'Access denied.');
            redirect('?page=dashboard');
        }
    }

    /** Get logged-in user's ID */
    public static function id(): ?int
    {
        return Session::get('user_id');
    }

    /** Get logged-in user's role */
    public static function role(): ?string
    {
        return Session::get('user_role');
    }

    /** Get logged-in user's name */
    public static function name(): ?string
    {
        return Session::get('user_name');
    }

    /** Get logged-in user data array */
    public static function user(): ?array
    {
        return Session::get('user_data');
    }

    /** Log a user in (set session variables) */
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        Session::set('user_id',   (int)$user['id']);
        Session::set('user_role', $user['role']);
        Session::set('user_name', $user['name']);
        Session::set('user_email', $user['email']);
        Session::set('user_data', $user);
    }

    /** Log the user out */
    public static function logout(): void
    {
        Session::destroy();
    }

    /** Check if current user is admin */
    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    /** Check if current user is supervisor */
    public static function isSupervisor(): bool
    {
        return self::role() === 'supervisor';
    }
}