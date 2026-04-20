<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentRecipient extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'document_recipients';
    //protected $primaryKey = 'document_recipient_id';
    protected $fillable = ['id','document_recipient_name'];

    public function documents(){
        return $this->hasMany('App\Models\Document','document_recipient_id','id');
    }

}
