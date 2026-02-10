<?php

namespace App\Console\Commands;

use App\FluentCode\Interfaces\Resource;
use App\FluentCode\Schema\Screens\Page;
use function Laravel\Prompts\confirm;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Nette\PhpGenerator\ClassType;
use Nette\PhpGenerator\Literal;
use Nette\PhpGenerator\PhpNamespace;
use Nette\PhpGenerator\PsrPrinter;

class MakeResource extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:resource {name : The name of the resource}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new FluentCode resource with CRUD pages';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $resourceName = Str::studly($name);

        $this->info("Creating FluentCode Resource: {$resourceName}");

        // Get all models
        $models = $this->getAvailableModels();

        // Interactive prompts
        $modelName = select(
            label: 'Select the related model',
            options: $models,
            default: !empty($models) ? array_key_first($models) : null
        );

        $title = text(
            label: 'Resource title',
            placeholder: Str::title(Str::snake($resourceName, ' ')),
            default: Str::title(Str::snake($resourceName, ' '))
        );

        $description = text(
            label: 'Resource description',
            placeholder: "Manage {$title}",
            default: "Manage {$title}"
        );

        $icon = text(
            label: 'Navigation icon',
            placeholder: 'heroicon-o-document-text',
            default: 'heroicon-o-document-text'
        );

        $navigationUrl = text(
            label: 'Navigation URL',
            placeholder: '/' . Str::slug($resourceName),
            default: '/' . Str::slug($resourceName)
        );

        $navigationGroup = text(
            label: 'Navigation group',
            placeholder: 'Resources',
            default: 'Resources'
        );

        $navigationSort = text(
            label: 'Navigation sort order',
            placeholder: '0',
            default: '0',
            validate: fn($value) => is_numeric($value) ? null : 'Must be a number'
        );

        // Create resource structure
        $resourcePath = app_path("FluentCode/Resources/{$resourceName}");
        $pagesPath = "{$resourcePath}/Pages";

        // Create directories
        File::ensureDirectoryExists($pagesPath);

        // Generate pages
        $this->generatePage($pagesPath, "Create{$resourceName}", $resourceName, $modelName);
        $this->generatePage($pagesPath, "Edit{$resourceName}", $resourceName, $modelName);
        $this->generatePage($pagesPath, "View{$resourceName}", $resourceName, $modelName);
        $this->generatePage($pagesPath, "List{$resourceName}", $resourceName, $modelName);

        // Generate resource config
        $this->generateResourceConfig(
            $resourcePath,
            $resourceName,
            $modelName,
            $title,
            $description,
            $icon,
            $navigationUrl,
            $navigationGroup,
            (int) $navigationSort
        );

        $this->newLine();
        $this->components->info("Resource [{$resourceName}] created successfully!");
        $this->newLine();
        $this->line("  Resource: <fg=green>app/FluentCode/Resources/{$resourceName}/{$resourceName}.php</>");
        $this->line("  Pages:");
        $this->line("    - <fg=green>app/FluentCode/Resources/{$resourceName}/Pages/Create{$resourceName}.php</>");
        $this->line("    - <fg=green>app/FluentCode/Resources/{$resourceName}/Pages/Edit{$resourceName}.php</>");
        $this->line("    - <fg=green>app/FluentCode/Resources/{$resourceName}/Pages/View{$resourceName}.php</>");
        $this->line("    - <fg=green>app/FluentCode/Resources/{$resourceName}/Pages/List{$resourceName}.php</>");

        return self::SUCCESS;
    }

    /**
     * Get available models from the app
     */
    protected function getAvailableModels(): array
    {
        $modelPath = app_path('Models');

        if (!File::exists($modelPath)) {
            return [];
        }

        $models = [];
        $files = File::files($modelPath);

        foreach ($files as $file) {
            $filename = $file->getFilenameWithoutExtension();
            if ($filename !== 'Model') {
                $models[$filename] = $filename;
            }
        }

        return $models;
    }

    /**
     * Generate a page class
     */
    protected function generatePage(string $path, string $pageName, string $resourceName, string $modelName): void
    {
        $namespace = new PhpNamespace("App\\FluentCode\\Resources\\{$resourceName}\\Pages");
        $namespace->addUse(Page::class);
        $namespace->addUse("App\\Models\\{$modelName}");

        $class = $namespace->addClass($pageName);
        $class->setExtends(Page::class);

        // Add model property
        $class->addProperty('model', new Literal($modelName . '::class'))
            ->setProtected()
            ->setType('string');

        // Add getSchema method
        $method = $class->addMethod('getSchema');
        $method->setReturnType('array');
        $method->setBody('return [
    // Add your components here
];');

        // Page-specific customizations
        if (Str::startsWith($pageName, 'Create')) {
            $this->addCreatePageMethods($class);
        } elseif (Str::startsWith($pageName, 'Edit')) {
            $this->addEditPageMethods($class);
        } elseif (Str::startsWith($pageName, 'View')) {
            $this->addViewPageMethods($class);
        } elseif (Str::startsWith($pageName, 'List')) {
            $this->addListPageMethods($class);
        }

        // Write file
        $printer = new PsrPrinter();
        $code = "<?php\n\n" . $printer->printNamespace($namespace);

        File::put("{$path}/{$pageName}.php", $code);
    }

    /**
     * Add methods specific to Create pages
     */
    protected function addCreatePageMethods(ClassType $class): void
    {
        $class->addMethod('save')
            ->setReturnType('mixed')
            ->setBody('// Implement save logic
return null;');
    }

    /**
     * Add methods specific to Edit pages
     */
    protected function addEditPageMethods(ClassType $class): void
    {
        $class->addMethod('update')
            ->setReturnType('mixed')
            ->setBody('// Implement update logic
return null;');
    }

    /**
     * Add methods specific to View pages
     */
    protected function addViewPageMethods(ClassType $class): void
    {
        $class->addMethod('load')
            ->setReturnType('mixed')
            ->setBody('// Implement load logic
return null;');
    }

    /**
     * Add methods specific to List pages
     */
    protected function addListPageMethods(ClassType $class): void
    {
        $class->addMethod('query')
            ->setReturnType('mixed')
            ->setBody('// Implement query logic
return null;');
    }

    /**
     * Generate resource config file
     */
    protected function generateResourceConfig(
        string $path,
        string $resourceName,
        string $modelName,
        string $title,
        string $description,
        string $icon,
        string $navigationUrl,
        string $navigationGroup,
        int $navigationSort
    ): void {
        $namespace = new PhpNamespace("App\\FluentCode\\Resources\\{$resourceName}");
        $namespace->addUse("App\\Models\\{$modelName}");
        $namespace->addUse(Resource::class);

        $class = $namespace->addClass($resourceName);

        $class->addImplement(Resource::class);

        // Add properties
        $class->addProperty('model', new Literal($modelName . '::class'))
            ->setProtected()
            ->setType('string')
            ->addComment('@var string');

        $class->addProperty('title', $title)
            ->setProtected()
            ->setType('string');

        $class->addProperty('description', $description)
            ->setProtected()
            ->setType('string');

        $class->addProperty('icon', $icon)
            ->setProtected()
            ->setType('string');

        $class->addProperty('navigationUrl', $navigationUrl)
            ->setProtected()
            ->setType('string');

        $class->addProperty('navigationGroup', $navigationGroup)
            ->setProtected()
            ->setType('string');

        $class->addProperty('navigationSort', $navigationSort)
            ->setProtected()
            ->setType('int');

        // Add table schema method
        $tableMethod = $class->addMethod('table');
        $tableMethod->setReturnType('array');
        $tableMethod->setStatic();
        $tableMethod->setBody('return [
    // Define table columns here
    // Example:
    // \'id\' => [\'label\' => \'ID\', \'sortable\' => true],
    // \'name\' => [\'label\' => \'Name\', \'sortable\' => true],
    // \'created_at\' => [\'label\' => \'Created\', \'sortable\' => true],
];');

        // Add form schema method
        $formMethod = $class->addMethod('form');
        $formMethod->setReturnType('array');
        $formMethod->setStatic();
        $formMethod->setBody('return [
    // Define form fields here using Components
    // Example:
    // Input::make()->name(\'name\')->label(\'Name\'),
    // Textarea::make()->name(\'description\')->label(\'Description\'),
];');

        // Add infoList schema method
        $infoListMethod = $class->addMethod('infoList');
        $infoListMethod->setReturnType('array');
        $infoListMethod->setStatic();
        $infoListMethod->setBody('return [
    // Define info list items here
    // Example:
    // [\'label\' => \'ID\', \'value\' => \'id\'],
    // [\'label\' => \'Name\', \'value\' => \'name\'],
    // [\'label\' => \'Created\', \'value\' => \'created_at\'],
];');

        // Write file
        $printer = new PsrPrinter();
        $code = "<?php\n\n" . $printer->printNamespace($namespace);

        File::put("{$path}/{$resourceName}.php", $code);
    }
}
