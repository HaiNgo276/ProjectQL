<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CreateCrudModule extends Command {

    protected $signature = 'make:crud {name} {--namespace=: The namespace for the CRUD structure}';

    protected $description = 'Created a Complete CRUD structure for a module';

    public function handle(){
        $name = $this->argument('name');
        $namespace = $this->option('namespace');
        $this->createController($name, $namespace);
        $this->createModel($name);
        $this->createRequest($name, $namespace);
        $this->createRepostiory($name, $namespace);
        $this->createServiceInterface($name, $namespace);
        $this->createService($name, $namespace);
        $this->createResource($name, $namespace);

    }

    private function createController($name, $namespace){
        $folder = app_path("Http/Controllers/V1/{$namespace}");
        File::ensureDirectoryExists($folder);
        $stub = $this->getStub('controller');
        $content = str_replace(
            [
                '{{namespace}}',
                '{{name}}'
            ],
            [
                $namespace,
                $name
            ],
            $stub
        );
        if (!File::exists("{$folder}/{$name}Controller.php")) {
            File::put("{$folder}/{$name}Controller.php", $content);
        }
    }

    private function createModel($name){
        $stub = $this->getStub('model');
        $content = str_replace('{{name}}', $name, $stub);
        if(!File::exists(app_path("Models/{$name}.php"))){
            File::put(app_path("Models/{$name}.php"), $content);
        }
    }


    private function createRequest($name, $namespace){
        $folder = app_path("Http/Requests/{$namespace}/{$name}");
        File::ensureDirectoryExists($folder);
        $requests = [
            'StoreRequest' => 'store-request',
            'UpdateRequest' => 'update-request',
            'RelationRequest' => 'relation-request',
            'BulkStoreRequest' => 'bulk-store-request',
            'BulkUpdateRequest' => 'bulk-update-request'
        ];

        foreach($requests as $key => $stubName){
            $stub = $this->getStub($stubName);
            $content = str_replace(
                [
                    '{{namespace}}',
                    '{{name}}'
                ],
                [
                    $namespace,
                    $name
                    
                ],
                $stub
            );
            if (!File::exists("{$folder}/{$key}.php")) {
                File::put("{$folder}/{$key}.php", $content);
            }
        }

    }

    private function createRepostiory($name, $namespace){
        $folder = app_path("Repositories/{$namespace}");
        File::ensureDirectoryExists($folder);
        $stub = $this->getStub('repository');
        $content = str_replace(
            [
                '{{namespace}}',
                '{{name}}'
            ],
            [
                $namespace,
                $name
            ],
            $stub
        );
        if (!File::exists("{$folder}/{$name}Repository.php")) {
            File::put("{$folder}/{$name}Repository.php", $content);
        }
    }

    private function createServiceInterface($name, $namespace)
    {
        $folder = app_path("Services/Interfaces/{$namespace}");
        File::ensureDirectoryExists($folder);
        $stub = $this->getStub('service-interface');
        $content = str_replace(
            [
                '{{namespace}}',
                '{{name}}'
            ],
            [
                $namespace,
                $name
            ],
            $stub
        );
        if (!File::exists("{$folder}/{$name}ServiceInterface.php")) {
            File::put("{$folder}/{$name}ServiceInterface.php", $content);
        }
    }

    private function createService($name, $namespace)
    {
        $folder = app_path("Services/Impl/{$namespace}");
        File::ensureDirectoryExists($folder);
        $stub = $this->getStub('service');
        $content = str_replace(
            [
                '{{namespace}}',
                '{{name}}',
                '{{snakeCase}}'
            ],
            [
                $namespace,
                $name,
                Str::snake($name)
            ],
            $stub
        );
        if (!File::exists("{$folder}/{$name}Service.php")) {
            File::put("{$folder}/{$name}Service.php", $content);
        }
    }

    private function createResource($name, $namespace)
    {
        $folder = app_path("Http/Resources/{$namespace}");
        File::ensureDirectoryExists($folder);
        $stub = $this->getStub('resource');
        $content = str_replace(
            [
                '{{namespace}}',
                '{{name}}'
            ],
            [
                $namespace,
                $name
            ],
            $stub
        );
        if (!File::exists("{$folder}/{$name}Resource.php")) {
            File::put("{$folder}/{$name}Resource.php", $content);
        }
    }

    private function getStub($type){
        return File::get(resource_path("stubs/{$type}.stub"));
    }
}
