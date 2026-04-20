<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentPriority extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'document_priorities';
    //protected $primaryKey = 'document_recipient_id';
    protected $fillable = ['id','document_priority_name'];

    public function documents(){
        return $this->hasMany('App\Models\Document','document_priority_id','id');
    }
}
