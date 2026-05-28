<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * All seeders use insertOrIgnore so this is safe to run multiple times.
     * The platform init container runs: php artisan migrate --seed --force
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            AgendaSeeder::class,
            CourseSeeder::class,
            DishSeeder::class,
            CocktailSeeder::class,
            MenuSeeder::class,
            ReservationSeeder::class,
            ReservationMenuSeeder::class,
            IngredientSeeder::class,
            CookieSeeder::class,
            CookieOrderSeeder::class,
            DishIngredientSeeder::class,
            EmailMessageSeeder::class,
            MenuDishSeeder::class,
            ReviewSeeder::class,
            TemplateWebpageSeeder::class,
            CookieOrderLineSeeder::class,
        ]);
    }
}
