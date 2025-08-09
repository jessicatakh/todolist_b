<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskController extends Model
{
use HasFactory;
protected $table = 'task_controllers';
protected $fillable = ['Title', 'Description'];
}
