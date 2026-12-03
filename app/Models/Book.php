<?php

namespace App\Models;

use App\Models\Borrow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    //TITRE, AUTEUR, DATE DE PUBLICATION, ISBN
    protected $fillable = [
        'title',
        'author',
        'publication_date',
        'isbn',
    ];
    //UN LIVRE PEUT ETRE EMPRUNTÉ PAR PLUSIEURS UTILISATEURS, MAIS UN EMPRUNT EST LIÉ À UN SEUL LIVRE.      
    public function borrows():HasMany
    {
        return $this->hasMany(Borrow::class);
    }   

}
