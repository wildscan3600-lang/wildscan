<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scans extends Model{
    protected $table = "scans";
    protected $fillable = ['id_manga','titre','cover','synopsis'];
    public $timestamps = false;
}