<?php

namespace App\Models;

use App\Models\Book;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrow extends Model
{
    //UN EMPRUNT A UNE DATE D'EMPRUNT, UNE DATE DE RETOUR
    protected $fillable = [
        'borrow_date',
        'return_date',
        'book_id',
        'user_id',
    ];
    //UN EMPRUNT EST LIÉ À UN SEUL LIVRE, MAIS UN LIVRE PEUT ÊTRE EMPRUNTÉ PAR PLUSIEURS UTILISATEURS.
    public function book():BelongsTo
    {
        return $this->belongsTo(Book::class);
    }  
 
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }   
   
}
