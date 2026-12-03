<?php

return [
    'required' => 'Laukas „:attribute“ yra privalomas.',
    'string' => 'Laukas „:attribute“ turi būti tekstas.',
    'integer' => 'Laukas „:attribute“ turi būti sveikasis skaičius.',
    'date' => 'Laukas „:attribute“ nėra tinkama data.',
    'email' => 'Laukas „:attribute“ turi būti galiojantis el. pašto adresas.',
    'in' => 'Pasirinkta netinkama „:attribute“ reikšmė.',

    'max' => [
        'numeric' => 'Laukas „:attribute“ negali būti didesnis nei :max.',
        'string' => 'Laukas „:attribute“ negali būti ilgesnis nei :max simbolių.',
    ],
    'min' => [
        'numeric' => 'Laukas „:attribute“ turi būti ne mažesnis nei :min.',
        'string' => 'Laukas „:attribute“ turi būti bent :min simbolių ilgio.',
    ],

    'custom' => [],

    'attributes' => [
        'title' => 'pavadinimas',
        'description' => 'aprašas',
        'date' => 'data',
        'address' => 'adresas',
        'country' => 'šalis',
        'participants_count' => 'dalyvių skaičius',
        'email' => 'el. paštas',
        'password' => 'slaptažodis',
    ],
];
