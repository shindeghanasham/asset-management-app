<?php
/**
 * Base Controller
 * All controllers extend this and get view rendering helpers.
 */

abstract class BaseController
{
    /**
     * Render a view file with data.
     *
     * @param string $view   e.g. 'admin/devices/index'
     * @param array  $data   Variables extracted into the view scope
     */
    protected function view(string $view, array $data = []): void
    {
        $data['flash_success'] = Session::flash('success');
        $data['flash_error']   = Session::flash('error');
        $data['flash_info']    = Session::flash('info');

        extract($data, EXTR_SKIP);

        $viewFile = APP_PATH . '/views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            die("View not found: {$view}");
        }

        // Layout wraps the view content
        $contentFile = $viewFile;
        require APP_PATH . '/views/layouts/main.php';
    }

    /** Render a view without any layout (for modals / partials) */
    protected function partial(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = APP_PATH . '/views/' . str_replace('.', '/', $view) . '.php';
        require $viewFile;
    }

    /** Redirect with a flash message */
    protected function redirectWith(string $url, string $type, string $message): never
    {
        Session::flash($type, $message);
        redirect($url);
    }
}