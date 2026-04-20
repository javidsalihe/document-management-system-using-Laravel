<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {

        $documentCount = Document::count();


        $documentsByRecipient = Document::selectRaw('document_recipient_id, COUNT(*) as count')
            ->groupBy('document_recipient_id')
            ->with('documentRecipient')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->documentRecipient->document_recipient_name ?? 'Unbekannt',
                    'count' => $item->count,
                ];
            });

        $labels = $documentsByRecipient->pluck('name');
        $data = $documentsByRecipient->pluck('count');


        $documentsByStatus = Document::selectRaw('document_status_id, COUNT(*) as count')
            ->groupBy('document_status_id')
            ->with('documentStatus')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->documentStatus->document_status_name ?? 'Unbekannt',
                    'count' => $item->count,
                ];
            });

        $status_labels = $documentsByStatus->pluck('name');
        $status_data = $documentsByStatus->pluck('count');


        // Dokumente nach Absender
        $documentsBySender = Document::selectRaw('document_sender_id, COUNT(*) as count')
            ->groupBy('document_sender_id')
            ->with('documentSender')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->documentSender->document_sender_name ?? 'Unbekannt',
                    'count' => $item->count,
                ];
            });

        $senderLabels = $documentsBySender->pluck('name');
        $senderData = $documentsBySender->pluck('count');


        return view('dashboard', compact('documentCount', 'labels', 'data','status_labels', 'status_data', 'senderLabels', 'senderData'));
    }

}
