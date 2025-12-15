<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;
use Illuminate\Support\Str;

class ContactSeeder extends Seeder
{
    public function run()
    {
        $names = [
            'Ana', 'Luis', 'Carlos', 'Zaid', 'Alicia', 'Bruno', 'Daniel',
            'Elena', 'Fernanda', 'Gabriel', 'Hugo', 'Irene', 'Jorge',
            'Karen', 'Laura', 'Mario', 'Natalia', 'Oscar', 'Paola',
            'Raul', 'Sofia', 'Tomas', 'Uriel', 'Valeria', 'Ximena',
            'Yahir', 'Zoe'
        ];

        foreach (range(1, 50) as $i) {
            $name = $names[array_rand($names)];

            Contact::create([
                'name'  => $name . ' ' . strtoupper(Str::random(1)) . strtolower(Str::random(4)),
                'phone' => strval(rand(3000000000, 3999999999)),
                'email' => strtolower($name) . $i . '@gmail.com',

            ]);
        }
    }
}


