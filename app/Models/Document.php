<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    // Set the table name if it's not the default
    protected $table = 'documents';

    // Set the primary key if it's not the default 'id'
    //protected $primaryKey = 'document_id';

    // Indicate whether the primary key is auto-incrementing
    //public $incrementing = true;

    // Set the field names that can be mass-assigned
    protected $fillable = [
        'id',
        'document_date',
        'document_file',
        'document_file_path',
        'document_status_id',
        'document_sender_id',
        'document_recipient_id',
        'document_saver_id',
        'category_id',
    ];



    public function documentType()
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function documentStatus()
    {
        return $this->belongsTo('App\Models\DocumentStatus', 'document_status_id', 'id');
    }

    public function documentSender()
    {
        return $this->belongsTo('App\Models\DocumentSender', 'document_sender_id', 'id');
    }

    public function documentRecipient()
    {
        return $this->belongsTo(DocumentRecipient::class, 'document_recipient_id', 'id');
    }

    public function documentPriorities()
    {
        return $this->belongsTo('App\Models\DocumentPriority', 'document_priority_id', 'id');
    }

    // Relationship to 'User' model (saver of the document)
    public function documentSaver()
    {
        return $this->belongsTo('App\Models\User', 'document_saver_id', 'id');
    }

    public function folder()
    {
        return $this->belongsTo(Folder::class, 'document_folder_id', 'id');
    }




}
