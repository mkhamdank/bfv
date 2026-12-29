<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QaMaterial extends Model
{
    protected $fillable = [
		'material_number', 'material_description','vendor','vendor_shortname','hpl','s_loc','created_by'
	];
}
