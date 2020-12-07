<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailActivationCode extends Model 
{

    // Definisikan Table
    protected $table = 'email_activation_codes';

    // Mass Assignment 
    protected $guarded = [];

}