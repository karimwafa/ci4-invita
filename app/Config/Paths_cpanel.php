<?php

namespace Config;

/**
 * Paths Configuration untuk cPanel Hosting
 * 
 * INSTRUKSI:
 * 1. Ganti 'username' dengan username cPanel Anda
 * 2. Upload file ini ke /home/username/undangan-ci4/app/Config/
 */

// Ganti 'username' dengan username cPanel Anda
$username = 'username';
$basePath = "/home/{$username}/undangan-ci4";

class Paths
{
    /**
     * Path ke folder system (vendor)
     */
    public string $systemDirectory = '/home/username/undangan-ci4/vendor/codeigniter4/framework/system';

    /**
     * Path ke folder app
     */
    public string $appDirectory = '/home/username/undangan-ci4/app';

    /**
     * Path ke folder writable
     */
    public string $writableDirectory = '/home/username/undangan-ci4/writable';

    /**
     * Path ke folder tests
     */
    public string $testsDirectory = '/home/username/undangan-ci4/tests';

    /**
     * View Directory Path
     */
    public string $viewDirectory = '/home/username/undangan-ci4/app/Views';

    public function __construct()
    {
        // Auto-detect username jika memungkinkan
        $currentPath = __DIR__;
        if (preg_match('/\/home\/([^\/]+)\//', $currentPath, $matches)) {
            $username = $matches[1];
            $basePath = "/home/{$username}/undangan-ci4";
            
            $this->systemDirectory = "{$basePath}/vendor/codeigniter4/framework/system";
            $this->appDirectory = "{$basePath}/app";
            $this->writableDirectory = "{$basePath}/writable";
            $this->testsDirectory = "{$basePath}/tests";
            $this->viewDirectory = "{$basePath}/app/Views";
        }
    }
}
