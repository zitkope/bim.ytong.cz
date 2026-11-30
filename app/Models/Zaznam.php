<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zaznam extends Model
{
    use HasFactory;
		
		protected $table = 'zaznam';
		
		protected $fillable = ['user_id','ip','tech_info','url','chyba','modul','popis'
				];
}
