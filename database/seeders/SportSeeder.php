<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Sport;
class SportSeeder extends Seeder {
    public function run(): void {
        Sport::create(['name' => 'Cricket']);
        Sport::create(['name' => 'Football']);
        Sport::create(['name' => 'Tennis']);
    }
}