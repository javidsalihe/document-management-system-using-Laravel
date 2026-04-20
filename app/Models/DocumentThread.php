<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentThread extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_document_id',
        'child_document_id',
        'relation_type'
    ];

    public function parentDocument()
    {
        return $this->belongsTo(DocumentEntry::class, 'parent_document_id');
    }

    public function childDocument()
    {
        return $this->belongsTo(DocumentEntry::class, 'child_document_id');
    }
}
