<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $this->call(RoleSeeder::class);

        // Usuario admin
        $admin = \App\Models\User::factory()->create([

            'name' => 'Admin User',

            'email' => 'admin@example.com',

            'password' => bcrypt('password123'),
        ]);

        // Asignar rol admin
        $adminRole = \App\Models\Role::where(
            'name',
            'admin'
        )->first();

        $admin->roles()->attach($adminRole);

        // Usuarios
        $users = \App\Models\User::factory(10)
            ->create();

        // Editores
        $editorRole = \App\Models\Role::where(
            'name',
            'editor'
        )->first();

        $users->random(5)
            ->each(function ($user)
                use ($editorRole) {

                $user->roles()
                    ->attach($editorRole);
            });

        // Categorías
        $categories =
            \App\Models\Category::factory(5)
                ->create();

        // Posts
        \App\Models\Post::factory(50)

            ->for($users->random(), 'author')

            ->for($categories->random(), 'category')

            ->create()

            ->each(function ($post) {

                // Tags
                $tags =
                    \App\Models\Tag::factory(3)
                        ->create();

                $post->tags()
                    ->attach($tags);

                // Comentarios
                \App\Models\Comment::factory(5)

                    ->for($post)

                    ->create();
            });
    }
}