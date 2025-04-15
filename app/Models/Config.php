<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Config extends Model
{
    use HasFactory;

    protected $fillable = ['numero', 'label', 'description'];

    public function getLabelNumero($label)
    {
        $conf = Config::where('label', $label)->first();
        return $conf->numero ?? '';
    }
}
