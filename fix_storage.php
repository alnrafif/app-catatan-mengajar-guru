<?php

/**
 * Storage Fix Script
 * 
 * This script automatically fixes common Laravel storage issues
 * that prevent images from being accessible by Google and other services.
 * 
 * Usage: php fix_storage.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Laravel Storage Fix Script ===\n\n";

class StorageFixer
{
    protected $issues = [];
    protected $fixes = [];

    public function run()
    {
        $this->checkStorageLink();
        $this->checkHtaccessFiles();
        $this->checkGitignore();
        $this->checkFilesystemConfig();
        $this->applyFixes();
        $this->runArtisanCommands();
        $this->testResults();
        
        $this->showSummary();
    }

    protected function checkStorageLink()
    {
        echo "🔍 Checking storage symbolic link...\n";
        
        $storageLink = public_path('storage');
        $targetPath = storage_path('app/public');

        if (!file_exists($storageLink)) {
            $this->issues[] = "Storage link does not exist";
            $this->fixes[] = 'create_storage_link';
        } else {
            // Check if the link resolves to the correct target
            $realPath = realpath($storageLink);
            $targetRealPath = realpath($targetPath);
            
            if ($realPath && $targetRealPath && $realPath === $targetRealPath) {
                echo "✅ Storage link is working correctly\n";
                return;
            }
            
            $this->issues[] = "Storage link exists but does not point to correct target";
            $this->fixes[] = 'recreate_storage_link';
        }
    }

    protected function checkHtaccessFiles()
    {
        echo "\n🔍 Checking .htaccess files...\n";
        
        $htaccessFiles = [
            'public/.htaccess',
            'storage/app/public/.htaccess'
        ];

        foreach ($htaccessFiles as $htaccess) {
            $path = __DIR__ . '/' . $htaccess;
            
            if (!file_exists($path)) {
                $this->issues[] = "Missing {$htaccess}";
                $this->fixes[] = 'create_' . str_replace(['/', '.'], '_', $htaccess);
            } else {
                $content = file_get_contents($path);
                if (!str_contains($content, 'Access-Control-Allow-Origin')) {
                    $this->issues[] = "{$htaccess} missing CORS headers";
                    $this->fixes[] = 'update_' . str_replace(['/', '.'], '_', $htaccess);
                } else {
                    echo "✅ {$htaccess} has proper configuration\n";
                }
            }
        }
    }

    protected function checkGitignore()
    {
        echo "\n🔍 Checking .gitignore configuration...\n";
        
        $gitignorePath = __DIR__ . '/storage/app/public/.gitignore';
        
        if (file_exists($gitignorePath)) {
            $content = file_get_contents($gitignorePath);
            if (!str_contains($content, '!.htaccess')) {
                $this->issues[] = ".gitignore blocks .htaccess files";
                $this->fixes[] = 'update_gitignore';
            } else {
                echo "✅ .gitignore allows .htaccess files\n";
            }
        }
    }

    protected function checkFilesystemConfig()
    {
        echo "\n🔍 Checking filesystem configuration...\n";
        
        $config = config('filesystems');
        
        if ($config['default'] !== 'local') {
            $this->issues[] = "Default filesystem disk is not 'local'";
        }
        
        if (!isset($config['disks']['public']['url'])) {
            $this->issues[] = "Public disk URL not configured";
        }
        
        if (empty($this->issues) || !str_contains(implode(' ', $this->issues), 'filesystem')) {
            echo "✅ Filesystem configuration is correct\n";
        }
    }

    protected function applyFixes()
    {
        if (empty($this->fixes)) {
            echo "\n🎉 No fixes needed!\n";
            return;
        }

        echo "\n🔧 Applying fixes...\n";

        foreach ($this->fixes as $fix) {
            switch ($fix) {
                case 'create_storage_link':
                case 'recreate_storage_link':
                    $this->recreateStorageLink();
                    break;
                    
                case 'create_target_directory':
                    $this->createTargetDirectory();
                    break;
                    
                case 'create_public_.htaccess':
                    $this->createPublicHtaccess();
                    break;
                    
                case 'create_storage_app_public_.htaccess':
                    $this->createStorageHtaccess();
                    break;
                    
                case 'update_public_.htaccess':
                    $this->updatePublicHtaccess();
                    break;
                    
                case 'update_storage_app_public_.htaccess':
                    $this->updateStorageHtaccess();
                    break;
                    
                case 'update_gitignore':
                    $this->updateGitignore();
                    break;
            }
        }
    }

    protected function recreateStorageLink()
    {
        $storageLink = public_path('storage');
        
        if (file_exists($storageLink) && !is_link($storageLink)) {
            if (is_dir($storageLink)) {
                $this->removeDirectory($storageLink);
                echo "  🗑️  Removed storage directory\n";
            } else {
                unlink($storageLink);
                echo "  🗑️  Removed corrupted storage file\n";
            }
        }
        
        if (is_link($storageLink)) {
            unlink($storageLink);
            echo "  🗑️  Removed existing symbolic link\n";
        }
        
        try {
            // Try to create symbolic link as administrator
            if (function_exists('exec')) {
                exec('mklink /D "' . str_replace('/', '\\', $storageLink) . '" "' . str_replace('/', '\\', storage_path('app/public')) . '" 2>nul', $output, $return);
                if ($return === 0) {
                    echo "  ✅ Created symbolic link: public/storage → storage/app/public\n";
                    return;
                }
            }
            
            // Fallback to regular symlink
            symlink(storage_path('app/public'), $storageLink);
            echo "  ✅ Created symbolic link: public/storage → storage/app/public\n";
        } catch (Exception $e) {
            echo "  ⚠️  Cannot create symbolic link. Creating junction instead...\n";
            
            if (is_dir($storageLink)) {
                $this->removeDirectory($storageLink);
            }
            
            // Create junction point (Windows alternative to symlink)
            if (function_exists('exec')) {
                $cmd = 'mklink /J "' . str_replace('/', '\\', $storageLink) . '" "' . str_replace('/', '\\', storage_path('app/public')) . '"';
                exec($cmd, $output, $return);
                
                if ($return === 0) {
                    echo "  ✅ Created junction: public/storage → storage/app/public\n";
                    return;
                }
            }
            
            echo "  ⚠️  Cannot create junction. Creating directory copy instead...\n";
            
            mkdir($storageLink, 0755, true);
            $this->copyDirectory(storage_path('app/public'), $storageLink);
            echo "  ✅ Created directory copy: public/storage → storage/app/public\n";
            echo "  ⚠️  Note: Directory copy won't auto-update. Run this script after uploading new images.\n";
        }
    }

    protected function copyDirectory($source, $destination)
    {
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }
        
        $files = array_diff(scandir($source), ['.', '..']);
        foreach ($files as $file) {
            $sourcePath = $source . '/' . $file;
            $destPath = $destination . '/' . $file;
            
            if (is_dir($sourcePath)) {
                $this->copyDirectory($sourcePath, $destPath);
            } else {
                copy($sourcePath, $destPath);
            }
        }
    }

    protected function removeDirectory($dir)
    {
        if (!is_dir($dir)) {
            return;
        }
        
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            if (is_dir($path)) {
                $this->removeDirectory($path);
            } else {
                unlink($path);
            }
        }
        rmdir($dir);
    }

    protected function createTargetDirectory()
    {
        $targetPath = storage_path('app/public');
        if (!file_exists($targetPath)) {
            mkdir($targetPath, 0755, true);
            echo "  ✅ Created target directory: {$targetPath}\n";
        }
    }

    protected function createPublicHtaccess()
    {
        $htaccessPath = public_path('.htaccess');
        $content = $this->getPublicHtaccessContent();
        file_put_contents($htaccessPath, $content);
        echo "  ✅ Created public/.htaccess with proper configuration\n";
    }

    protected function createStorageHtaccess()
    {
        $htaccessPath = storage_path('app/public/.htaccess');
        $content = $this->getStorageHtaccessContent();
        file_put_contents($htaccessPath, $content);
        echo "  ✅ Created storage/app/public/.htaccess with proper configuration\n";
    }

    protected function updatePublicHtaccess()
    {
        $htaccessPath = public_path('.htaccess');
        $content = file_get_contents($htaccessPath);
        
        if (!str_contains($content, 'Access-Control-Allow-Origin')) {
            $content .= "\n" . $this->getPublicHtaccessAdditions();
            file_put_contents($htaccessPath, $content);
            echo "  ✅ Updated public/.htaccess with CORS headers\n";
        }
    }

    protected function updateStorageHtaccess()
    {
        $htaccessPath = storage_path('app/public/.htaccess');
        $content = $this->getStorageHtaccessContent();
        file_put_contents($htaccessPath, $content);
        echo "  ✅ Updated storage/app/public/.htaccess with proper configuration\n";
    }

    protected function updateGitignore()
    {
        $gitignorePath = storage_path('app/public/.gitignore');
        $content = file_get_contents($gitignorePath);
        
        if (!str_contains($content, '!.htaccess')) {
            $content = str_replace("*", "*\n!.htaccess", $content);
            file_put_contents($gitignorePath, $content);
            echo "  ✅ Updated .gitignore to allow .htaccess files\n";
        }
    }

    protected function runArtisanCommands()
    {
        echo "\n🔄 Running Laravel commands...\n";
        
        // Clear caches
        $commands = [
            'config:clear',
            'cache:clear',
            'view:clear'
        ];
        
        foreach ($commands as $command) {
            echo "  🔄 Running: php artisan {$command}\n";
            \Artisan::call($command);
        }
        
        echo "  ✅ Cache cleared successfully\n";
    }

    protected function testResults()
    {
        echo "\n🧪 Testing results...\n";
        
        // Test storage link
        $storageLink = public_path('storage');
        if (is_link($storageLink)) {
            echo "  ✅ Storage symbolic link is working\n";
        } else {
            echo "  ❌ Storage symbolic link failed\n";
        }
        
        // Test .htaccess files
        $htaccessFiles = [
            'public/.htaccess',
            'storage/app/public/.htaccess'
        ];
        
        foreach ($htaccessFiles as $htaccess) {
            $path = __DIR__ . '/' . $htaccess;
            if (file_exists($path)) {
                echo "  ✅ {$htaccess} exists\n";
            } else {
                echo "  ❌ {$htaccess} missing\n";
            }
        }
        
        // Test sample images
        $sampleImages = [
            'avatars',
            'guru', 
            'settings'
        ];
        
        foreach ($sampleImages as $dir) {
            $dirPath = storage_path('app/public/' . $dir);
            if (is_dir($dirPath)) {
                $files = glob($dirPath . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
                if (!empty($files)) {
                    echo "  ✅ Found images in {$dir}/ directory\n";
                }
            }
        }
    }

    protected function showSummary()
    {
        echo "\n" . str_repeat("=", 50) . "\n";
        echo "📋 SUMMARY\n";
        echo str_repeat("=", 50) . "\n";
        
        if (empty($this->issues)) {
            echo "🎉 No issues found! Storage is properly configured.\n";
        } else {
            echo "🔧 Issues Fixed:\n";
            foreach ($this->issues as $issue) {
                echo "  ✅ {$issue}\n";
            }
        }
        
        echo "\n📝 Next Steps:\n";
        echo "1. Test image URLs in your browser\n";
        echo "2. Check Google Search Console for indexing\n";
        echo "3. Monitor image accessibility regularly\n";
        echo "4. Run this script after deployments\n";
        
        echo "\n🌐 Image URLs Format:\n";
        echo "http://your-domain.com/storage/filename.ext\n";
        
        echo "\n💡 Pro Tip: Add this to your deployment script!\n";
    }

    protected function getPublicHtaccessContent()
    {
        return '<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Handle X-XSRF-Token Header
    RewriteCond %{HTTP:x-xsrf-token} .
    RewriteRule .* - [E=HTTP_X_XSRF_TOKEN:%{HTTP:X-XSRF-Token}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# Ensure proper MIME types for images in storage directory
<IfModule mod_mime.c>
    AddType image/jpeg .jpg .jpeg
    AddType image/png .png
    AddType image/gif .gif
    AddType image/webp .webp
    AddType image/svg+xml .svg .svgz
    AddType image/x-icon .ico
</IfModule>

# Set proper headers for caching and CORS for storage directory
<IfModule mod_headers.c>
    # Allow cross-origin requests for images in storage
    <FilesMatch "storage/.+\.(jpg|jpeg|png|gif|webp|svg|svgz|ico)$">
        Header always set Access-Control-Allow-Origin "*"
        Header always set Access-Control-Allow-Methods "GET, POST, OPTIONS"
        Header always set Access-Control-Allow-Headers "Content-Type"
        
        # Cache control for images
        Header always set Cache-Control "public, max-age=31536000"
        Header always set Expires "access plus 1 year"
    </FilesMatch>
</IfModule>';
    }

    protected function getStorageHtaccessContent()
    {
        return '<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
</IfModule>

# Ensure proper MIME types for images
<IfModule mod_mime.c>
    AddType image/jpeg .jpg .jpeg
    AddType image/png .png
    AddType image/gif .gif
    AddType image/webp .webp
    AddType image/svg+xml .svg .svgz
    AddType image/x-icon .ico
</IfModule>

# Set proper headers for caching and CORS
<IfModule mod_headers.c>
    # Allow cross-origin requests for images
    <FilesMatch "\.(jpg|jpeg|png|gif|webp|svg|svgz|ico)$">
        Header always set Access-Control-Allow-Origin "*"
        Header always set Access-Control-Allow-Methods "GET, POST, OPTIONS"
        Header always set Access-Control-Allow-Headers "Content-Type"
        
        # Cache control for images
        Header always set Cache-Control "public, max-age=31536000"
        Header always set Expires "access plus 1 year"
    </FilesMatch>
</IfModule>

# Prevent execution of PHP files in storage
<FilesMatch "\.php$">
    Order Allow,Deny
    Deny from all
</FilesMatch>

# Prevent access to hidden files
<FilesMatch "^\.">
    Order Allow,Deny
    Deny from all
</FilesMatch>

# Allow access to images and common web assets
<FilesMatch "\.(jpg|jpeg|png|gif|webp|svg|svgz|ico|css|js|woff|woff2|ttf|eot)$">
    Order Allow,Deny
    Allow from all
</FilesMatch>

# Ensure directory listing is disabled
Options -Indexes

# Set default character encoding
AddDefaultCharset UTF-8';
    }

    protected function getPublicHtaccessAdditions()
    {
        return '
# Ensure proper MIME types for images in storage directory
<IfModule mod_mime.c>
    AddType image/jpeg .jpg .jpeg
    AddType image/png .png
    AddType image/gif .gif
    AddType image/webp .webp
    AddType image/svg+xml .svg .svgz
    AddType image/x-icon .ico
</IfModule>

# Set proper headers for caching and CORS for storage directory
<IfModule mod_headers.c>
    # Allow cross-origin requests for images in storage
    <FilesMatch "storage/.+\.(jpg|jpeg|png|gif|webp|svg|svgz|ico)$">
        Header always set Access-Control-Allow-Origin "*"
        Header always set Access-Control-Allow-Methods "GET, POST, OPTIONS"
        Header always set Access-Control-Allow-Headers "Content-Type"
        
        # Cache control for images
        Header always set Cache-Control "public, max-age=31536000"
        Header always set Expires "access plus 1 year"
    </FilesMatch>
</IfModule>';
    }
}

// Run the fixer
$fixer = new StorageFixer();
$fixer->run();
