<?php
if (!function_exists('app_base_url')) {
    function app_base_url()
    {
        static $baseUrl = null;
        if ($baseUrl !== null) {
            return $baseUrl;
        }

        $projectRoot = realpath(dirname(__DIR__));
        $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;

        if ($projectRoot && $documentRoot) {
            $projectRootNorm = str_replace('\\', '/', $projectRoot);
            $documentRootNorm = str_replace('\\', '/', $documentRoot);

            if (strpos($projectRootNorm, $documentRootNorm) === 0) {
                $relative = trim(substr($projectRootNorm, strlen($documentRootNorm)), '/');
                $baseUrl = $relative === '' ? '' : '/' . $relative;
                return $baseUrl;
            }
        }

        $baseUrl = '';
        return $baseUrl;
    }
}

if (!function_exists('app_url')) {
    function app_url($path = '')
    {
        $path = ltrim($path, '/');
        $base = app_base_url();

        if ($path === '') {
            return $base === '' ? '/' : $base . '/';
        }

        return ($base === '' ? '' : $base) . '/' . $path;
    }
}

if (!function_exists('student_upload_dir_fs')) {
    function student_upload_dir_fs()
    {
        return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'students' . DIRECTORY_SEPARATOR;
    }
}

if (!function_exists('student_upload_base_web')) {
    function student_upload_base_web()
    {
        return app_url('uploads/students');
    }
}

