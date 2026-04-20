<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    protected $fillable = ['name'];

    public function documents()
    {
        return $this->hasMany(Document::class, 'document_folder_id', 'id');
    }

    public function document_entry(){
        return $this->hasMany(DocumentEntry::class,'document_sender_id','id');
    }

}
