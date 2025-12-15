<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class FillPhonesSeeder extends Seeder
{
    public function run(): void
    {
        Contact::whereNull('phone')
            ->orWhere('phone', '')
            ->get()
            ->each(function ($c) {
                $c->phone = fake()->numerify('##########'); // 10 dígitos
                $c->save();
            });
    }
}
