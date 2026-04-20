<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use Illuminate\Http\Request;

class DocumentTypeController extends Controller
{

    public function index()
    {
        $documentType = DocumentType::all()->sortByDesc('created_at');
        return view('document-type.index', compact('documentType'));
    }
    public function create()
    {
        return view('document-type.create');
    }
    public function store(Request $request)
    {
        $saveDocumentTypeName = DocumentType::create($request->all());
        $saveDocumentTypeName ? $message = "Dokumenttyp erfolgreich aktualisiert" : $message = "Dokumenttypaktualisierung fehlgeschlagen";
        return redirect()->route('documentType.index')->with('storeMessage', $message);

    }
    public function show(DocumentType $documentType)
    {
       return view('document-type.show', compact('documentType'));
    }
    public function edit(DocumentType $documentType)
    {
        return view('document-type.edit', compact('documentType'));
    }
    public function update(Request $request, DocumentType $documentType)
    {
        $updateDocumentTypename =  $documentType->update($request->all());
        $updateDocumentTypename ? $message = "Document Type Updated Successfully" : $message = "Document Type Updated Failed";
        return redirect()->route('documentType.index',['documentType' => $documentType])->with('updateMessage', $message);
    }
    public function destroy(DocumentType $documentType)
    {
//        اکر به اساس ای دیی بود از این استفاده کن
      //$result = DocumentType::destroy($documentType->id);
      $result = $documentType->delete();
      if($result){
          $message = 'Dokumenttyp erfolgreich gelöscht';
      }else{
          $message = 'etwas ist schiefgelaufen';
      }
      return redirect()->route('documentType.index')->with('success', $message);
    }
}
