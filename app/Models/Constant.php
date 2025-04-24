<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Constant extends Model
{
    use HasFactory;

    protected $fillable = [
        'label', 'value'
    ];

    public function getLabelValue(String $label)
    {
        $constant = $this->where('label',$label);
        if($constant){
            return $constant->value;
        }
        return null;
    }
}
