<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;
use App\Models\DocumentRecipient;

class DocumentRecipientSeeder extends Seeder
{

    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        $documentRecipient = new DocumentRecipient();
        $documentRecipient::create(['document_recipient_name' => 'Mohammad Sharif Wahidi']);
    }
}
