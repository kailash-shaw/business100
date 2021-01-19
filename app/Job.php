<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $guarded = [];

    public function employmentType()
    {
        return $this->belongsTo('App\EmploymentType', 'employment_type_id', 'id');
    }

    public function contractType()
    {
        return $this->belongsTo('App\ContractType', 'contract_type_id', 'id');
    }
}
