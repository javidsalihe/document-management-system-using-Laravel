<?php

namespace App\Http\Controllers;
use App\Models\DocumentPriority;
use Illuminate\Http\Request;

class DocumentPriorityController extends Controller
{
    public function index()
    {
        $documentPriority = DocumentPriority::all()->sortByDesc('created_at');
        return view('document-priority.index', compact('documentPriority'));
    }
    public function create()
    {
        //return view('document-status.create');
    }
    public function store(Request $request)
    {
        $saveDocumentPriorityName = DocumentPriority::create($request->all());
        $saveDocumentPriorityName ? $message = "Dokumentpriority erfolgreich erstellt" : $message = "Erstellung des Dokumentpriority fehlgeschlagen";
        return redirect()->route('documentPriority.index')->with('storeMessage', $message);

    }
    public function show(DocumentPriority $documentPriority)
    {
        //return view('document-priority.show', compact('documentPriority'));
    }
    public function edit(DocumentPriority $DocumentPriority)
    {
        //return view('document-status.edit', compact('DocumentPriority'));
    }
    public function update(Request $request, DocumentPriority $documentPriority)
    {
        $updateDocumentPriorityname =  $documentPriority->update($request->all());
        $updateDocumentPriorityname ? $message = "Dokumentpriority erfolgreich aktualisiert" : $message = "Dokumentpriorityaktualisierung fehlgeschlagen";
        return redirect()->route('documentPriority.index',['documentPriority' => $documentPriority])->with('updateMessage', $message);
    }
    public function destroy(DocumentPriority $documentPriority)
    {
        $result = $documentPriority->delete();
        if($result){
            $message = 'Dokumentpriority erfolgreich gelöscht';
        }else{
            $message = 'etwas ist schiefgelaufen';
        }
        return redirect()->route('documentPriority.index')->with('success', $message);
    }
}
