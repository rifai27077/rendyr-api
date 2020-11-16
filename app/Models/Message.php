<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Message extends Model
{

    // Menggunakan Factory
    use HasFactory;

   

    // Definisikan Table
    protected $table = 'messages';

    // Mass Assignment 
    protected $guarded = [];

    protected $fillable =['is_read'];

    
    /**
     * Eloquent Relation
     */


    // Belongs
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userXRole()
    {
        return $this->belongsTo(UserXRole::class);
    }

    

}