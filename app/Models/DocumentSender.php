<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentSender extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'document_senders';
    //protected $primaryKey = 'document_sender_id';
    protected $fillable = ['id','document_sender_name'];
    public function documents(){
        return $this->hasMany('App\Models\Document','document_sender_id','id');
    }

    public function document_entry(){
        return $this->hasMany(DocumentEntry::class,'document_sender_id','id');
    }

}
