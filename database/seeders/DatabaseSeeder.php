<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Usuario de prueba opcional (evitar duplicados por email)
        User::updateOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Usuario de prueba',
                'password' => bcrypt('password'),
            ]
        );

        // Limpiar datos anteriores
        Project::truncate();
        Skill::truncate();

        // Proyectos ejemplo
        // 1) Leoni - Control y gestión de archivos digitales (Electron)
        Project::create([
            'title' => 'Sistema de Gestión de Archivos Digitales Leoni',
            'slug' => 'leoni-gestion-archivos-digitales',
            'role' => 'Desarrollador Desktop con Electron',
            'tech_stack' => 'Electron, JavaScript',
            'image_url' => null,
            'github_url' => null,
            'live_url' => null,
            'short_description' => 'Aplicación de escritorio para el control y gestión de archivos digitales para Leoni.',
            'description' => 'Sistema desarrollado con Electron para organizar, buscar y controlar versiones de documentos digitales, facilitando el acceso del personal autorizado y mejorando el flujo de trabajo interno.',
            'sort_order' => 1,
            'is_highlighted' => true,
        ]);

        // 2) ICATSON - Sistema similar pero desarrollado en Laravel
        Project::create([
            'title' => 'Sistema de Control de Archivos ICATSON',
            'slug' => 'icatson-control-archivos',
            'role' => 'Desarrollador Full Stack',
            'tech_stack' => 'Laravel, MySQL, Bootstrap',
            'image_url' => null,
            'github_url' => null,
            'live_url' => null,
            'short_description' => 'Aplicación web para gestionar y controlar archivos académicos y administrativos de ICATSON.',
            'description' => 'Solución desarrollada en Laravel que permite administrar documentos, asignar permisos por rol y generar reportes para el área administrativa.',
            'sort_order' => 2,
            'is_highlighted' => true,
        ]);

        // 3) Portafolio personal
        Project::create([
            'title' => 'Portafolio Personal',
            'slug' => 'portafolio-personal',
            'role' => 'Desarrollador Backend / Frontend',
            'tech_stack' => 'Laravel, Tailwind CSS',
            'image_url' => null,
            'github_url' => null,
            'live_url' => null,
            'short_description' => 'Sitio web para mostrar proyectos, habilidades y contacto.',
            'description' => 'Portafolio diseñado para presentar mi experiencia a empresas de tecnología.',
            'sort_order' => 3,
            'is_highlighted' => true,
        ]);

        // Habilidades ejemplo
        $skills = [
            ['name' => 'PHP', 'category' => 'Backend', 'level' => 4, 'icon' => 'fa-brands fa-php', 'is_primary' => true],
            ['name' => 'Laravel', 'category' => 'Backend', 'level' => 4, 'icon' => 'fa-brands fa-laravel', 'is_primary' => true],
            ['name' => 'JavaScript', 'category' => 'Frontend', 'level' => 3, 'icon' => 'fa-brands fa-js', 'is_primary' => true],
            ['name' => 'HTML & CSS', 'category' => 'Frontend', 'level' => 4, 'icon' => 'fa-solid fa-code', 'is_primary' => true],
            ['name' => 'MySQL', 'category' => 'Base de Datos', 'level' => 3, 'icon' => 'fa-solid fa-database', 'is_primary' => true],
        ];

        foreach ($skills as $data) {
            Skill::create($data);
        }
    }
}
