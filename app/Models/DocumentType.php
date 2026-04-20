<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DocumentType extends Model
{

    use HasFactory;
    public $timestamps = true;
    protected $table = 'document_types';
    //protected $primaryKey = 'document_type_id';
    protected $fillable = ['id', 'document_type_name'];

    public function documents(){
        return $this->hasMany('App\Models\Document','document_type_id','id');
    }
}

