<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CadastroModel extends Model
{
    use HasFactory;

    protected $table = "tbcadastro";

    public $timestamps = false; 
	protected $fillable = ['NomeCadastro'];
}
