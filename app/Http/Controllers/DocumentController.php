<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentPriority;
use App\Models\DocumentRecipient;
use App\Models\DocumentSender;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\Category;
use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DocumentController extends Controller
{

    public function index()
    {
        $documents = Document::with(
            'documentStatus',
            'documentSender',
            'documentRecipient',
            'documentPriorities',
            'folder',
        )->orderBy('documents.created_at', 'desc')
            ->get();

       // dd($documents);

        return view('document.index',compact('documents'));
    }
    public function create()
    {
        $document_type = DocumentType::all();
        $document_sender = DocumentSender::all();
        $document_priority = DocumentPriority::all();
        $document_recipient = DocumentRecipient::all();
        $document_status = DocumentStatus::all();
        $document_folder = Folder::all();
        $document_types = DocumentType::all();
        return view('document.create', compact("document_type", "document_sender", "document_priority", "document_recipient", "document_status", "document_folder", "document_types"));
    }
    public function store(Request $request)
    {

        // Custom validation messages
        $customMessages = [
            'document_file.required' => 'Bitte laden Sie eine Dokumentdatei hoch.',
            'document_file.mimes' => 'Nur PDF-, JPG-, JPEG- und PNG-Dateien sind zulässig.',
            'document_file.max' => 'Die Dokumentdatei sollte nicht größer als 10 MB sein.',
        ];
        // Manually validate with custom messages
        $validator = Validator::make($request->all(), [
            'document_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:52300',  // max 10MB
        ], $customMessages);
        // Check if validation fails
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)  // Pass the validation errors
                ->withInput();            // Preserve input data for re-population
        }

        $validated = $request->validate([
            'document_purpose' => 'required|string',
            'document_date' => 'required|date_format:d.m.Y',
        ]);

        // Create a new Document instance to save
        $saveDocument = new Document();
        $saveDocument->document_purpose =  trim($request->input('document_purpose')); // Assume you have input for document purpose
        $saveDocument->document_name = trim($request->input('document_name'));
        $saveDocument->document_date = trim($request->input('document_date')); // Default to current date if not provided


        if($request->document_folder_id == "add_new_folder") {
            $saveNewFolder = new Folder();
            $saveNewFolder->name = $request->input('name', null);
            $saveNewFolder->save();
            $saveDocument->document_folder_id = $saveNewFolder->id;
        }else{
            $saveDocument->document_folder_id = trim($request->input('document_folder_id'));
        }


        if($request->document_sender_id == "add_new_sender") {
            $saveNewSender = new DocumentSender();
            $saveNewSender->document_sender_name = $request->input('document_sender_name');
            $saveNewSender->document_sender_address = $request->input('document_sender_address', null);
            $saveNewSender->save();
            $saveDocument->document_sender_id = $saveNewSender->id;
        }else{
            $saveDocument->document_sender_id = $request->input('document_sender_id');
        }

        if($request->document_recipient_id == "add_new_recipient") {
            $saveNewRecipient = new DocumentRecipient();
            $saveNewRecipient->document_recipient_name = $request->input('document_recipient_name');
            $saveNewRecipient->document_recipient_code_number = $request->input('document_recipient_code_number', null);
            $saveNewRecipient->save();
            $saveDocument->document_recipient_id = $saveNewRecipient->id;
        }else{
            $saveDocument->document_recipient_id = $request->input('document_recipient_id');
        }

        if($request->document_status_id == "add_new_status") {
            $saveNewStatus = new DocumentStatus();
            $saveNewStatus->document_status_name = $request->input('document_status_name');
            $saveNewStatus->save();
            $saveDocument->document_status_id = $saveNewStatus->id;
        }else{
            $saveDocument->document_status_id = $request->input('document_status_id');
        }


        // start document type
        if($request->document_type_id == "add_new_type") {
            $saveNewType = new DocumentType();
            $saveNewType->document_type_name = $request->input('document_type_name');
            $saveNewType->save();
            $saveDocument->document_type_id = $saveNewType->id;
        }else{
            $saveDocument->document_type_id = $request->input('document_type_id');
        }
        //end document type


        if($request->document_priority_id == "add_new_priority") {
            $saveNewPriority = new DocumentPriority();
            $saveNewPriority->document_priority_name = $request->input('document_priority_name');
            $saveNewPriority->save();
            $saveDocument->document_priority_id = $saveNewPriority->id;
        }else{
            $saveDocument->document_priority_id = $request->input('document_priority_id');
        }
        $saveDocument->document_saver_id = Auth::id();


        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');

            $extension = $file->getClientOriginalExtension();
            $filename = str()->uuid() . time() . '.' . $extension;


/*            $filename = str()->uuid() . time() . '-' . preg_replace('/[^a-zA-Z0-9-_\.]/', '', $file->extension());*/

            //$path = $file->store('documents');
            $path = $file->storeAs('/documents', $filename);
            $saveDocument->document_file = $filename;
            $saveDocument->document_file_path = $path;

        }

        // Save the document record in the database
        if ($saveDocument->save()) {
            return redirect()->route('document.create')->with('success', 'Dokument erfolgreich gespeichert');
        } else {
            return redirect()->back()
                ->withErrors(['document_file' => 'Fehler beim Speichern des Dokuments. Bitte versuchen Sie es erneut.'])
                ->withInput();
        }
    }
    public function show(Document $document)
    {
        //
    }
    public function edit(Document $document)
    {
        $document_sender = DocumentSender::all();
        $document_priority = DocumentPriority::all();
        $document_recipient = DocumentRecipient::all();
        $document_status = DocumentStatus::all();
        $document_types = DocumentType::all();
        $folders = Folder::all();
        return view('document.edit', compact('document', 'document_sender', 'document_priority', 'document_recipient', 'document_status', 'document_types', 'folders'));
    }
    public function update(Request $request, Document $document)
    {
        // Custom validation messages
        $customMessages = [
            'document_file.mimes' => 'Nur PDF-, JPG-, JPEG- und PNG-Dateien sind zulässig.',
            'document_file.max' => 'Die Dokumentdatei sollte nicht größer als 10 MB sein.',
        ];

        // Validate input
        $validator = Validator::make($request->all(), [
            'document_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'document_purpose' => 'required|string',
            'document_date' => 'required|date_format:d.m.Y',
        ], $customMessages);

        // Check if validation fails
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update document fields
        $document->document_purpose = trim($request->input('document_purpose'));
        $document->document_name = trim($request->input('document_name'));
        $document->document_date = trim($request->input('document_date'));

        if($request->document_folder_id == "add_new_folder") {
            $saveNewFolder = Folder::create([
                'name' => trim($request->input('name')),
            ]);
            $document->document_folder_id = $saveNewFolder->id;
        }else{
            $document->document_folder_id = trim($request->input('document_folder_id'));
        }

        // Handle sender
        if ($request->document_sender_id == "add_new_sender") {
            $newSender = DocumentSender::create([
                'document_sender_name' => $request->input('document_sender_name'),
                'document_sender_address' => $request->input('document_sender_address', null),
            ]);
            $document->document_sender_id = $newSender->id;
        } else {
            $document->document_sender_id = $request->input('document_sender_id');
        }


        // start document type
        if($request->document_type_id == "add_new_type") {
            $newType = DocumentType::create([
                'document_type_name' => $request->input('document_type_name'),
            ]);
            $document->document_type_id = $newType->id;
        }else{
            $document->document_type_id = $request->input('document_type_id');
        }
        //end document type




        // Handle recipient
        if ($request->document_recipient_id == "add_new_recipient") {
            $newRecipient = DocumentRecipient::create([
                'document_recipient_name' => $request->input('document_recipient_name'),
                'document_recipient_code_number' => $request->input('document_recipient_code_number', null),
            ]);
            $document->document_recipient_id = $newRecipient->id;
        } else {
            $document->document_recipient_id = $request->input('document_recipient_id');
        }

        // Handle status
        if ($request->document_status_id == "add_new_status") {
            $newStatus = DocumentStatus::create([
                'document_status_name' => $request->input('document_status_name'),
            ]);
            $document->document_status_id = $newStatus->id;
        } else {
            $document->document_status_id = $request->input('document_status_id');
        }

        // Handle priority
        if ($request->document_priority_id == "add_new_priority") {
            $newPriority = DocumentPriority::create([
                'document_priority_name' => $request->input('document_priority_name'),
            ]);
            $document->document_priority_id = $newPriority->id;
        } else {
            $document->document_priority_id = $request->input('document_priority_id');
        }

        // Handle file upload
        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $filename = str()->uuid() . time() . '.' . $file->extension();
            $path = $file->storeAs('/documents', $filename);

            // Delete old file if it exists
            if ($document->document_file_path) {
                Storage::delete($document->document_file_path);
            }

            $document->document_file = $filename;
            $document->document_file_path = $path;
        }

        // Save the updated document
        if ($document->save()) {
            return redirect()->route('document.edit', $document->id)->with('success', 'Dokument erfolgreich aktualisiert');
        } else {
            return redirect()->back()
                ->withErrors(['document_file' => 'Fehler beim Aktualisieren des Dokuments. Bitte versuchen Sie es erneut.'])
                ->withInput();
        }
    }
    public function destroy(Document $document)
    {
        //
    }

    //start folder methode
    public function folderView()
    {
        $years = Document::whereNotNull('document_date')
            ->selectRaw('SUBSTRING(document_date, 7, 4) as year, COUNT(*) as total')
            ->groupBy('year')
            ->orderBy('year', 'desc')
            ->get();

        $recipients = DB::table('document_recipients')->select('id', 'document_recipient_name')->get();
        $senders = DB::table('document_senders')
            ->join('documents', 'document_senders.id', '=', 'documents.document_sender_id')
            ->select('document_senders.id', 'document_senders.document_sender_name')
            ->distinct()
            ->get();

        $statuses = DB::table('document_statuses')
            ->join('documents', 'document_statuses.id', '=', 'documents.document_status_id')
            ->select('document_statuses.id', 'document_statuses.document_status_name')
            ->distinct()
            ->get();

        return view('document.folder-view', compact('years', 'recipients', 'senders', 'statuses'));
    }
    public function recipientsBySender($senderId)
    {
        return DB::table('document_recipients')
            ->join('documents', 'document_recipients.id', '=', 'documents.document_recipient_id')
            ->where('documents.document_sender_id', $senderId)
            ->select('document_recipients.id', 'document_recipient_name')
            ->distinct()
            ->get();
    }
    public function yearsBySenderRecipient($senderId, $recipientId)
    {
        return Document::where('document_sender_id', $senderId)
            ->where('document_recipient_id', $recipientId)
            ->whereNotNull('document_date')
            ->selectRaw('SUBSTRING(document_date, 7, 4) as year')
            ->distinct()
            ->orderByDesc('year')
            ->get();
    }
    public function monthsByYear($senderId, $recipientId, $year)
    {
        $months = Document::where('document_sender_id', $senderId)
            ->where('document_recipient_id', $recipientId)
            ->whereRaw('SUBSTRING(document_date, 7, 4) = ?', [$year])
            ->selectRaw('SUBSTRING(document_date, 4, 2) as month')
            ->distinct()
            ->get();

        $monthNames = [
            '01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April',
            '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August',
            '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December',
        ];

        foreach ($months as &$month) {
            $month->month_name = $monthNames[$month->month];
        }

        return response()->json($months);
    }
    public function documentsByMonth($senderId, $recipientId, $year, $month)
    {
        return Document::where('document_sender_id', $senderId)
            ->where('document_recipient_id', $recipientId)
            ->whereRaw('SUBSTRING(document_date, 7, 4) = ?', [$year])
            ->whereRaw('SUBSTRING(document_date, 4, 2) = ?', [$month])
            ->get();
    }
    public function downloadDocument($filename)
    {
        if (auth()->check()) {
            return Storage::disk('local')->download('documents/' . $filename);
        }else{
            abort(404, 'File not found.');
        }
    }
    public function viewDocument($filename)
    {
        $document = Document::where('document_file', 'like', '%' . $filename)->firstOrFail();

        $filePath = Storage::disk('local')->path('documents/'.$document->document_file);

        if (file_exists($filePath)) {
            return response()->file($filePath);
        } else {
            abort(404, 'File not found.');
        }
    }

}
