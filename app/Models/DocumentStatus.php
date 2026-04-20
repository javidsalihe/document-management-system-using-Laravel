<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DocumentStatus extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'document_statuses';
    //protected $primaryKey = 'document_status_id';
    protected $fillable = ['id','document_status_name'];
    //protected $fillable = ['document_type_id','unit_apartment_id'];

    public function documents(){
        return $this->hasMany('App\Models\Document','document_status_id','id');
    }

}
