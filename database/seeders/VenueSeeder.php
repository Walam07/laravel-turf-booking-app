<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Venue;
use App\Models\Sport;
class VenueSeeder extends Seeder {
    public function run(): void {
        $cricket = Sport::where('name', 'Cricket')->first();
        $football = Sport::where('name', 'Football')->first();
        $tennis = Sport::where('name', 'Tennis')->first();
        Venue::create(['name' => 'Cricket Turf 1', 'price' => 500.00, 'sport_id' => $cricket->id]);
        Venue::create(['name' => 'Football Turf A', 'price' => 750.00, 'sport_id' => $football->id]);
        Venue::create(['name' => 'Tennis Court 3', 'price' => 400.00, 'sport_id' => $tennis->id]);
    }
}