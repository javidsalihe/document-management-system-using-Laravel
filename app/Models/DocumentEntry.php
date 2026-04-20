<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'document_date',
        'to',
        'folder_id',
        'file_name',
        'file_path',
        'user_id',
        'summary'
    ];

    public function to()
    {
        return $this->belongsTo(DocumentSender::class, 'to');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function folder()
    {
        return $this->belongsTo(Folder::class, 'folder_id');
    }

    public function threads()
    {
        return $this->hasMany(DocumentThread::class, 'parent_document_id');
    }

    public function relatedThreads()
    {
        return $this->hasMany(DocumentThread::class, 'child_document_id');
    }
}
