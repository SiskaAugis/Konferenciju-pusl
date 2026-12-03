<?php

namespace Database\Seeders;

use App\Models\Conference;
use Illuminate\Database\Seeder;

class ConferenceSeeder extends Seeder
{
    /**
     * Seed the conferences table.
     */
    public function run(): void
    {
        $conferences = [
            [
                'title' => 'Jaunųjų mokslininkų konferencija',
                'description' => 'Konferencijos tikslas – suteikti galimybę jauniesiems mokslininkams pristatyti savo vykdomus tyrimus informacijos saugos ir informacinių sistemų srityse.',
                'date' => '2025-03-13',
                'address' => 'Saulėtekio al. 11, Vilnius',
                'country' => 'LT',
                'participants_count' => 120,
            ],
            [
                'title' => 'Informacinių technologijų sauga',
                'description' => 'Kasmetinė konferencija apie kibernetinį saugumą, duomenų apsaugą ir naujausias grėsmes.',
                'date' => '2025-05-22',
                'address' => 'Studentų g. 50, Kaunas',
                'country' => 'LT',
                'participants_count' => 250,
            ],
            [
                'title' => 'Web Development Summit',
                'description' => 'Praktiniai pranešimai apie Laravel, JavaScript karkasus ir modernias web architektūras.',
                'date' => '2025-06-10',
                'address' => 'Brīvības iela 72, Rīga',
                'country' => 'LV',
                'participants_count' => 300,
            ],
            [
                'title' => 'Baltijos šalių dirbtinio intelekto forumas',
                'description' => 'Forume pristatomi dirbtinio intelekto taikymo pavyzdžiai versle, švietime ir viešajame sektoriuje.',
                'date' => '2025-09-18',
                'address' => 'Narva mnt 5, Tallinn',
                'country' => 'EE',
                'participants_count' => 410,
            ],
            [
                'title' => 'Duomenų bazių dienos',
                'description' => 'Dvi dienos, skirtos reliacinėms ir NoSQL duomenų bazėms, jų optimizavimui bei administravimui.',
                'date' => '2025-10-03',
                'address' => 'Plac Defilad 1, Warszawa',
                'country' => 'PL',
                'participants_count' => 180,
            ],
            [
                'title' => 'Programinės įrangos kokybės konferencija',
                'description' => 'Testavimas, kodo kokybė, CI/CD ir komandų darbo praktikos kuriant programinę įrangą.',
                'date' => '2025-11-14',
                'address' => 'Unter den Linden 6, Berlin',
                'country' => 'DE',
                'participants_count' => 520,
            ],
            [
                'title' => 'Žaliųjų technologijų forumas',
                'description' => 'Tvarių technologijų, energijos efektyvumo ir skaitmeninės transformacijos aptarimas.',
                'date' => '2026-02-06',
                'address' => 'Mannerheimintie 13, Helsinki',
                'country' => 'FI',
                'participants_count' => 230,
            ],
            [
                'title' => 'Atvirojo kodo bendruomenės susitikimas',
                'description' => 'Atvirojo kodo projektų autorių ir naudotojų susitikimas, praktinės dirbtuvės ir diskusijos.',
                'date' => '2026-04-17',
                'address' => 'Drottninggatan 71, Stockholm',
                'country' => 'SE',
                'participants_count' => 150,
            ],
            [
                'title' => 'Debesų kompiuterijos konferencija',
                'description' => 'Debesų paslaugų architektūra, konteineriai, Kubernetes ir kaštų valdymas.',
                'date' => '2026-05-29',
                'address' => 'Damrak 1, Amsterdam',
                'country' => 'NL',
                'participants_count' => 640,
            ],
            [
                'title' => 'Kibernetinių incidentų valdymo seminaras',
                'description' => 'Praktinis seminaras apie incidentų aptikimą, reagavimą ir atkūrimą.',
                'date' => '2026-09-24',
                'address' => 'Gedimino pr. 9, Vilnius',
                'country' => 'LT',
                'participants_count' => 90,
            ],
            [
                'title' => 'Mobiliųjų programėlių dienos',
                'description' => 'iOS, Android ir kryžminių platformų kūrimo patirtys, UX ir našumo optimizavimas.',
                'date' => '2026-11-12',
                'address' => 'Baker Street 221, London',
                'country' => 'GB',
                'participants_count' => 370,
            ],
            [
                'title' => 'Tarptautinė duomenų mokslo konferencija',
                'description' => 'Duomenų analizė, mašininis mokymasis ir vizualizacijos realiuose projektuose.',
                'date' => '2027-01-21',
                'address' => 'Market Street 100, San Francisco',
                'country' => 'US',
                'participants_count' => 800,
            ],
            [
                'title' => 'Laravel kūrėjų susitikimas',
                'description' => 'Praktiniai pranešimai apie Laravel 12, testavimą ir diegimą.',
                'date' => '2027-03-18',
                'address' => 'Gedimino pr. 1, Vilnius',
                'country' => 'LT',
                'participants_count' => 200,
            ],
        ];

        foreach ($conferences as $conference) {
            Conference::create($conference);
        }
    }
}
