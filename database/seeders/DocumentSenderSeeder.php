<?php

namespace Database\Seeders;

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;
use App\Models\DocumentSender;

class DocumentSenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sender = [
            'Polizei Berlin',
            'Berliner Feuerwehr',
            'Landesamt für Bürger- und Ordnungsangelegenheiten (LABO)',
            'Landesamt für Einwanderung',
            'Berliner Bäderbetriebe',
            'Amt für Statistik Berlin-Brandenburg',
            'Finanzamt Berlin',
            'Bezirksämter Berlin',
            'Senatsverwaltung für Inneres und Sport',
            'Senatsverwaltung für Bildung, Jugend und Familie',
            'Senatsverwaltung für Umwelt, Mobilität, Verbraucher- und Klimaschutz',
            'Senatsverwaltung für Wirtschaft, Energie und Betriebe',
            'Senatsverwaltung für Stadtentwicklung, Bauen und Wohnen',
            'Senatsverwaltung für Gesundheit, Pflege und Gleichstellung',
            'Senatsverwaltung für Integration, Arbeit und Soziales',
            'Senatsverwaltung für Finanzen',
            'Bundesdruckerei',
            'Berliner Verkehrsbetriebe (BVG)',
            'Deutsche Rentenversicherung Berlin-Brandenburg',
            'Jobcenter Berlin',
            'Arbeitsagentur Berlin',
            'Hauptzollamt Berlin',
            'Generalstaatsanwaltschaft Berlin',
            'Landeskriminalamt Berlin',
            'Verfassungsschutz Berlin',
            'Kammergericht Berlin',
            'Amtsgericht Berlin',
            'Landgericht Berlin',
            'Sozialgericht Berlin',
            'Finanzgericht Berlin-Brandenburg',
            'Verwaltungsgericht Berlin',
            'Hochschulen und Universitäten in Berlin',
            'Deutsches Patent- und Markenamt',
            'Landesdenkmalamt Berlin',
            'Landesamt für Gesundheit und Soziales (LAGeSo)',
            'Landesarbeitsgericht Berlin-Brandenburg',
            'Gewerbeaufsichtsamt Berlin',
            'Bundesanstalt für Immobilienaufgaben (BImA)',
            'Bundesnachrichtendienst (BND)',
            'Berliner Datenschutzbeauftragter',
            'Berliner Senatskanzlei',
            'Landesamt für Verfassungsschutz',
            'Staatsanwaltschaft Berlin',
            'Landesamt für Mess- und Eichwesen Berlin-Brandenburg',
            'IHK Berlin (Industrie- und Handelskammer)',
            'Handwerkskammer Berlin',
            'Rundfunk Berlin-Brandenburg (rbb)',
            'Berliner Wasserbetriebe',
            'Technologiestiftung Berlin'
        ];

        foreach ($sender as $send) {
            DocumentSender::create(['document_sender_name' => $send]);
        }
    }
}
