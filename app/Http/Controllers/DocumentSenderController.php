<?php

namespace App\Http\Controllers;

use App\Models\DocumentSender;
use Illuminate\Http\Request;

class DocumentSenderController extends Controller
{
    public function index()
    {
        $documentSender = DocumentSender::all()->sortByDesc('created_at');
        return view('document-sender.index', compact('documentSender'));
    }
    public function create()
    {
        //return view('document-status.create');
    }
    public function store(Request $request)
    {
        $saveDocumentSender = new DocumentSender();
        $saveDocumentSender->document_sender_name = trim($request['document_sender_name']);
        $saveDocumentSender->document_sender_address = trim($request['document_sender_address']);
        $saveDocumentSender->save();
        $saveDocumentSender ? $message = "Dokumentsender erfolgreich erstellt" : $message = "Erstellung des Dokumentsender fehlgeschlagen";
        return redirect()->route('documentSender.index')->with('storeMessage', $message);

    }
    public function show(DocumentSender $documentSender)
    {
        //return view('document-sender.show', compact('$documentSender'));
    }
    public function edit(DocumentSender $documentSender)
    {
        //return view('document-sender.edit', compact('documentSender'));
    }
    public function update(Request $request, DocumentSender $documentSender)
    {
        $updateDocumentSender = DocumentSender::where('id',$documentSender->id)->update([
            'document_sender_name' => trim($request['document_sender_name']),
            'document_sender_address' => trim($request['document_sender_address']),
        ]);
        $updateDocumentSender ? $message = "Dokumentsender erfolgreich aktualisiert" : $message = "Dokumentsenderaktualisierung fehlgeschlagen";
        return redirect()->route('documentSender.index',['documentSender' => $documentSender])->with('updateMessage', $message);

    }
    public function destroy(DocumentSender $documentSender)
    {
        $result = $documentSender->delete();
        if($result){
            $message = 'Dokumentsender erfolgreich gelöscht';
        }else{
            $message = 'etwas ist schiefgelaufen';
        }
        return redirect()->route('documentSender.index')->with('success', $message);
    }
}
