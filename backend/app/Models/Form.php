<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Form extends Model
{
   protected $fillable = [
      'name',
      'slug',
      'allowed_domains',
      'description',
      'limit_one_response',
      'creator_id'
   ];

   protected function casts(): array
   {
      return [
         'allowed_domains' => 'array',
         'limit_one_response' => 'boolean'
      ];
   }

   protected $hidden = [
      'allowed_domains',
      'created_id'
   ];

   public function questions(): HasMany
   {
      return $this->HasMany(Question::class);
   }

   const UPDATED_AT = null;
}
