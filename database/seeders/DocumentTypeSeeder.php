<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;
use App\Models\DocumentType;

class DocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        $priorities = [
            "Mietvertrag",
            "Stromvertrag",
            "Gasvertrag",
            "Wasservertrag",
            "Versicherungsvertrag",
            "Rechnungen",
            "Garantieschein",
            "Kaufbelege",
            "Ärztliche",
            "Steuerunterlagen",
            "Bankunterlagen",
            "Arbeitsvertrag",
            "Gehaltsabrechnungen",
            "Bewerbungsunterlagen",
            "Fortbildungszertifikate",
            "Projektunterlagen",
            "Arbeitszeugnisse",
            "Urlaubsanträge",
            "Krankmeldungen"
        ];

        foreach ($priorities as $priority) {
            DocumentType::create(['document_type_name' => $priority]);
        }
    }
}
