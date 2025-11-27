<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentChunk extends Model
{
    protected $fillable = ['doc_id','chunk_index','page_numbers','text','embedding'];
    protected $casts = [
        'embedding' => 'array'
    ];
}
