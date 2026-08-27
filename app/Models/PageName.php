<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageName extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    //Relationship with Breadcrumb
    public function breadcrumbs()
    {
        return $this->hasMany(Breadcrumb::class);
    }
}
