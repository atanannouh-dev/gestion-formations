<?php

namespace Tests\Feature;

use App\Models\Demande;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormationDemandesSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_seeder_creates_ten_linked_formations_and_demands_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('formations', 10);
        $this->assertDatabaseCount('demandes', 10);
        $this->assertSame(10, Demande::has('formation')->count());
    }
}
