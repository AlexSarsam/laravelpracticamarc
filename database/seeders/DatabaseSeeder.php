<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Admin user
        $admin = User::create([
            'name'              => 'Admin',
            'email'             => 'admin@blog.com',
            'password'          => Hash::make('password'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        // Regular users
        $user1 = User::create([
            'name'              => 'María García',
            'email'             => 'maria@blog.com',
            'password'          => Hash::make('password'),
            'role'              => 'user',
            'email_verified_at' => now(),
        ]);

        $user2 = User::create([
            'name'              => 'Carlos López',
            'email'             => 'carlos@blog.com',
            'password'          => Hash::make('password'),
            'role'              => 'user',
            'email_verified_at' => now(),
        ]);

        // Posts de ejemplo
        $posts = [
            [
                'author_id'    => $admin->id,
                'title'        => 'Bienvenidos a LaraBlog',
                'content'      => "Este es el primer post de LaraBlog, una aplicación de blog construida con Laravel 12, Jetstream y Livewire.\n\nEn este blog podrás crear y compartir tus publicaciones, comentar en los posts de otros usuarios, y mucho más.\n\n¡Esperamos que lo disfrutes!",
                'status'       => 'published',
                'publish_date' => now()->subDays(5),
            ],
            [
                'author_id'    => $admin->id,
                'title'        => 'Laravel 12: Novedades y mejoras',
                'content'      => "Laravel 12 trae consigo una serie de mejoras y nuevas características que hacen el desarrollo web más fácil y eficiente.\n\nEntre las principales novedades se encuentran:\n- Mejoras en el sistema de routing\n- Nuevos helpers de colecciones\n- Soporte mejorado para TypeScript en el frontend\n- Optimizaciones de rendimiento\n\nFue lanzado en febrero de 2025 y ha recibido una gran acogida por la comunidad.",
                'status'       => 'published',
                'publish_date' => now()->subDays(4),
            ],
            [
                'author_id'    => $user1->id,
                'title'        => 'Mi experiencia con Jetstream',
                'content'      => "Jetstream es un scaffolding de aplicación para Laravel que proporciona una implementación robusta para el inicio de sesión de la aplicación, registro, verificación de correo electrónico, autenticación de dos factores...\n\nDespués de usarlo en varios proyectos, puedo decir que Jetstream ahorra muchísimo tiempo de desarrollo y proporciona una base sólida y segura para cualquier aplicación.",
                'status'       => 'published',
                'publish_date' => now()->subDays(3),
            ],
            [
                'author_id'    => $user2->id,
                'title'        => 'Tailwind CSS: El framework de CSS utility-first',
                'content'      => "Tailwind CSS ha revolucionado la forma en que desarrollamos interfaces web. En lugar de escribir CSS personalizado, utilizamos clases utilitarias predefinidas directamente en el HTML.\n\nAlgunos beneficios:\n- Mayor velocidad de desarrollo\n- Diseños consistentes\n- Fácil de mantener\n- Excelente rendimiento en producción\n\nSi aún no lo has probado, te animo a que lo hagas en tu próximo proyecto.",
                'status'       => 'published',
                'publish_date' => now()->subDays(2),
            ],
            [
                'author_id'    => $admin->id,
                'title'        => 'Draft: Próximas funcionalidades',
                'content'      => "Este es un post en borrador con las próximas funcionalidades que planeamos agregar al blog:\n\n1. Sistema de etiquetas\n2. Buscador de posts\n3. Notificaciones en tiempo real\n4. API REST\n\nPronto publicaremos más detalles.",
                'status'       => 'draft',
                'publish_date' => now()->subDay(),
            ],
        ];

        foreach ($posts as $postData) {
            $post = Post::create($postData);

            // Comentarios de muestra
            Comment::create([
                'post_id'   => $post->id,
                'author_id' => $user1->id,
                'content'   => '¡Excelente post! Muy informativo y bien escrito. Gracias por compartirlo.',
            ]);

            Comment::create([
                'post_id'   => $post->id,
                'author_id' => $user2->id,
                'content'   => 'Totalmente de acuerdo con lo que mencionas. Yo tuve una experiencia similar.',
            ]);
        }
    }
}

