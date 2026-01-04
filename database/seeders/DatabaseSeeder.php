<?php 

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Buat 10 User dan Registration secara eksplisit
        $users = User::factory(50)->create();
    }
}
