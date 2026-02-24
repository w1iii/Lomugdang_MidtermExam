<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeaturesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tbl_features')->insert([
            [
                'name'        => 'Model',
                'description' => 'Represents the data and business logic of the application. In Laravel, models interact with the database using Eloquent ORM, allowing developers to query and manipulate data using an expressive, object-oriented syntax.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'View',
                'description' => 'Handles the presentation layer of the application. Views are responsible for displaying data to the user and are typically written using Blade, Laravel\'s powerful templating engine.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Controller',
                'description' => 'Acts as an intermediary between the Model and the View. Controllers handle incoming HTTP requests, process data through models, and return appropriate responses or views to the user.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Routes',
                'description' => 'Define the URL endpoints of the application and map them to specific controllers or closures. Laravel routes are defined in the routes/web.php or routes/api.php files and support RESTful routing.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Middleware',
                'description' => 'Provides a mechanism to filter and inspect HTTP requests entering the application. Common uses include authentication, logging, CORS handling, and input validation before reaching the controller.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Blade Templates',
                'description' => 'Laravel\'s built-in templating engine that allows developers to write clean, readable templates with features like template inheritance, sections, components, and directives such as @if, @foreach, and @yield.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Migrations',
                'description' => 'Version control for the database schema. Migrations allow developers to define and modify database tables using PHP code, making it easy to share and synchronize database changes across teams and environments.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Seeders',
                'description' => 'Used to populate the database with initial or test data. Seeders are PHP classes that use DB facades or Eloquent models to insert records, and can be run using the php artisan db:seed command.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Database',
                'description' => 'Laravel provides a unified API for interacting with various database systems such as MySQL, PostgreSQL, SQLite, and SQL Server. It supports both raw SQL queries and the fluent Query Builder for convenient data access.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Eloquent ORM',
                'description' => 'Laravel\'s built-in Object-Relational Mapper that provides an elegant ActiveRecord implementation for working with the database. Each database table has a corresponding Model class used to interact with that table.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
