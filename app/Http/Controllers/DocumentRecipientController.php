<?php

namespace App\Http\Controllers;

use App\Models\DocumentRecipient;
use Illuminate\Http\Request;


class DocumentRecipientController extends Controller
{
    public function index()
    {
        $documentRecipient = DocumentRecipient::all()->sortByDesc('created_at');
        return view('document-recipient.index', compact('documentRecipient'));
    }
    public function create()
    {
        //return view('document-status.create');
    }
    public function store(Request $request)
    {
        $saveDocumentRecipientName = new DocumentRecipient;
        $saveDocumentRecipientName->document_recipient_name = trim($request['document_recipient_name']);
        $saveDocumentRecipientName->document_recipient_code_number = trim($request['document_recipient_code_number']);
        $saveDocumentRecipientName->save();
        $saveDocumentRecipientName ? $message = "Dokumentrecipient erfolgreich erstellt" : $message = "Erstellung des Dokumentrecipient fehlgeschlagen";
        return redirect()->route('documentRecipient.index')->with('storeMessage', $message);

    }
    public function show(DocumentRecipient $documentRecipient)
    {
        //return view('document-recipient.show', compact('documentPriority'));
    }
    public function edit(DocumentRecipient $documentRecipient)
    {
        //return view('document-status.edit', compact('DocumentPriority'));
    }
    public function update(Request $request, DocumentRecipient $documentRecipient)
    {
        $updateDocumentRecipient = DocumentRecipient::where('id',$documentRecipient->id)->update([
            'document_recipient_name' => trim($request['document_recipient_name']),
             'document_recipient_code_number' => trim($request['document_recipient_code_number']),
        ]);
        $updateDocumentRecipient ? $message = "Dokumentrecipient erfolgreich aktualisiert" : $message = "Dokumentrecipientaktualisierung fehlgeschlagen";
        return redirect()->route('documentRecipient.index',['documentRecipient' => $documentRecipient])->with('updateMessage', $message);

    }
    public function destroy(DocumentRecipient $documentRecipient)
    {
        $result = $documentRecipient->delete();
        if($result){
            $message = 'Dokumentrecipient erfolgreich gelöscht';
        }else{
            $message = 'etwas ist schiefgelaufen';
        }
        return redirect()->route('documentRecipient.index')->with('success', $message);
    }
}
