<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;
use App\Models\DocumentPriority;

class DocumentPrioritySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        $priorities = ['öffentlich', 'vertraulich', 'dringend', 'hoch', 'mittel', 'niedrig'];
        foreach ($priorities as $priority) {
            DocumentPriority::create(['document_priority_name' => $priority]);
        }
    }
}
