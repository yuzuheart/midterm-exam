<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaraTSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('laravel')->insert([
            ['name' => 'Model', 'description' => 'The main handler for dealing with the Database. Code that involves the interaction with the Database is programmed here; as Models are the only part of the MVC cycle which are able to access it. It does this through Eloquent ORM.'],
            ['name' => 'View', 'description' => 'The View presents the UI, as well as where users interact with the application itself. It is both the beginning and end of the cycle; users send requests through the view, and the application updates the view based on the cycled process.'],
            ['name' => 'Controller', 'description' => 'The "brain" of the application. The controller handles the logic and main programming, processing requests from Routes and View interaction, while also having access to the Database via Models. Outputs are then passed on back to the user.'],
            ['name' => 'Routes', 'description' => 'Routes are the first step for user requests in entering the MVC cycle. Routes direct requests around the application; often primarily towards Controllers, where the requests are processed, but not before Middleware specific to the routes are run.'],
            ['name' => 'Middleware', 'description' => 'Middleware is run directly after Routes; When a user request is routed, the Middleware specific to that route processes the user request before allowing it to pass through. Middleware is often used for authentication.'],
            ['name' => 'Blade Templates', 'description' => 'Blade Templates are the primary format Laravel uses for UI. These are what subsist of the Views in Laravels MVC cycle; the templates are processed into proper UI, and Laravels programming inputs data into the UI.'],
            ['name' => 'Migrations', 'description' => 'Migrations act as "version control" for Laravel, especially useful for Laravel projects with multiple people working on it. Migration formats allow changes to different parts of the application to be logged before being processed.'],
            ['name' => 'Seeders', 'description' => 'Seeders "seed" the Database with hard-written code. This is often sample text or static data not meant to be changed; programmers often utilize seeders with SQL tables to store data.'],
            ['name' => 'Database', 'description' => 'The Database is the storage area for a Laravel application. Long-form data is stored here, and is otherwise inaccessible by other parts of Laravel aside from the Model, via the Eloquent ORM.'],
            ['name' => 'Eloquent ORM', 'description' => 'The Database is the storage area for a Laravel application. Long-form data is stored here, and is otherwise inaccessible by other parts of Laravel aside from the Model, via the Eloquent ORM.']
        ]);
    }
}
