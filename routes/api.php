<?php

use Illuminate\Support\Facades\Route;
use App\Models\Contact;

Route::get('/contacts', function () {
    return Contact::with('image')->get()->map(function ($contact) {
        return [
            'id' => $contact->id,
            'name' => $contact->name,
            'email' => $contact->email,
            'phone' => $contact->phone, // ✅ AQUI
            'image_url' => optional($contact->image)->url // ✅ evita error si no tiene imagen
        ];
    });
});
