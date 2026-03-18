<?php

namespace Database\Seeders;

use App\Models\Articol;
use App\Models\User;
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
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Adaugare date de test pentru articole
        Articol::create([
            'titlu' => 'Introducere in Laravel',
            'continut' => 'Laravel este un framework PHP modern, elegant si robust. El ofera toate instrumentele necesare pentru a construi aplicatii web pline de putere.'
        ]);

        Articol::create([
            'titlu' => 'Cum sa folosesti Models si Controllers',
            'continut' => 'Models-urile in Laravel (Eloquent ORM) permit interactiunea cu baza de date in mod elegant. Controllers-urile gestioneaza logica aplicatiei si raspunsurile HTTP.'
        ]);

        Articol::create([
            'titlu' => 'Blade Templates - Puterea Sabloanelor',
            'continut' => 'Blade este motorul de template-uri Laravel. Ofera sintaxa intuitiva pentru construirea vederilor, cu suport pentru inheritance si componente reutilizabile.'
        ]);
    }
}
