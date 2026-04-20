<?php

namespace App\Http\Controllers;

use App\Models\DocumentStatus;
use Illuminate\Http\Request;

class DocumentStatusController extends Controller
{
    public function index()
    {
        $documentStatus = DocumentStatus::all()->sortByDesc('created_at');
        return view('document-status.index', compact('documentStatus'));
    }
    public function create()
    {
        //return view('document-status.create');
    }
    public function store(Request $request)
    {
        $saveDocumentStatusName = DocumentStatus::create($request->all());
        $saveDocumentStatusName ? $message = "Dokumentstatus erfolgreich erstellt" : $message = "Erstellung des Dokumentstatus fehlgeschlagen";
        return redirect()->route('documentStatus.index')->with('storeMessage', $message);

    }
    public function show(DocumentStatus $documentStatus)
    {
        return view('document-status.show', compact('documentStatus'));
    }
    public function edit(DocumentStatus $documentStatus)
    {
        //return view('document-status.edit', compact('documentStatus'));
    }
    public function update(Request $request, DocumentStatus $documentStatus)
    {
        $updateDocumentTypename =  $documentStatus->update($request->all());
        $updateDocumentTypename ? $message = "Dokumenttyp erfolgreich aktualisiert" : $message = "Dokumenttypaktualisierung fehlgeschlagen";
        return redirect()->route('documentStatus.index',['documentStatus' => $documentStatus])->with('updateMessage', $message);
    }
    public function destroy(DocumentStatus $documentStatus)
    {
        $result = $documentStatus->delete();
        if($result){
            $message = 'Dokumentstatus erfolgreich gelöscht';
        }else{
            $message = 'etwas ist schiefgelaufen';
        }
        return redirect()->route('documentStatus.index')->with('success', $message);
    }
}
