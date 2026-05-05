<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GamesKey extends Model
{
    // Define a tabela correta do banco de dados
    protected $table = 'games_keys';

    // Permite gravar todos os campos (merchant_id, merchant_key, etc)
    protected $guarded = [];
}
