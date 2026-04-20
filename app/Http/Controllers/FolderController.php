<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Folder;

class FolderController extends Controller
{

    public function index()
    {
        $folder = Folder::all()->sortByDesc('created_at');


        return view('document-folder.index', compact('folder'));

    }
    public function create()
    {
        //return view('document-status.create');
    }
    public function store(Request $request)
    {
        $saveFolderName = Folder::create($request->all());
        $saveFolderName ? $message = "Ordne erfolgreich erstellt" : $message = "Erstellung des Ordne fehlgeschlagen";
        return redirect()->route('folders.index')->with('storeMessage', $message);

    }
    public function show(Folder $folder)
    {
        //return view('document-priority.show', compact('documentPriority'));
    }
    public function edit(Folder $folder)
    {
        //return view('document-status.edit', compact('DocumentPriority'));
    }
    public function update(Request $request, Folder $folder)
    {
        $updateFolderName =  $folder->update($request->all());
        $updateFolderName ? $message = "Ordne erfolgreich aktualisiert" : $message = "Ordneaktualisierung fehlgeschlagen";
        return redirect()->route('folders.index',['folder' => $folder])->with('updateMessage', $message);
    }
    public function destroy(Folder $folder)
    {
        $result = $folder->delete();
        if($result){
            $message = 'Ordne erfolgreich gelöscht';
        }else{
            $message = 'etwas ist schiefgelaufen';
        }
        return redirect()->route('folders.index')->with('success', $message);
    }

}
