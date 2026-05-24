<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BankAccountSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BankAccount::factory()
            ->count(50)
            ->sequence(fn (Sequence $sequence) => [
                'balance' => round(500_000_000 * $sequence->index / 49, 2),
            ])
            ->create();
    }
}
