<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateControllerDocumentation extends Command
{
    protected $signature = 'docs:controllers';
    protected $description = 'Generate documentation for all controllers and their methods';

    public function handle()
    {
        $controllerPath = app_path('Http/Controllers');
        $output = "# Controllers\n\n";

        $files = File::allFiles($controllerPath);

        foreach ($files as $file) {
            $relativePath = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getRealPath());
            $className = str_replace('.php', '', $file->getFilename());

            $output .= "## {$className}\n";
            $output .= "**Location:** {$relativePath}\n\n";

            $content = File::get($file->getRealPath());
            preg_match_all('/public function\s+(\w+)/', $content, $matches);

            if (!empty($matches[1])) {
                $output .= "### Methods\n";
                foreach ($matches[1] as $method) {
                    $output .= "- {$method}()\n";
                }
                $output .= "\n";
            }
        }

        $docsPath = base_path('docs');
        if (!File::exists($docsPath)) {
            File::makeDirectory($docsPath);
        }

        File::put($docsPath . '/controllers.md', $output);

        $this->info('✅ Controller documentation generated at docs/controllers.md');
    }
}
