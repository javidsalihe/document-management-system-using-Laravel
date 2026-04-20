<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;
use App\Models\DocumentStatus;

class DocumentStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        $documentStatus = new DocumentStatus();
        $documentStatus::create(['document_status_name' => 'archiviert']);
        $documentStatus::create(['document_status_name' => 'überarbeitung']);
    }
}
