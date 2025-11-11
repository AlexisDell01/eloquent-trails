<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $table = 'notes'; //Indica que migracion usa este modelo

    protected $fillable = [  //Valores que se puede introducir por el usuario
        'title',
        'description',
        'deadline',
        'done'
    ];

    protected $guarded = [  //Valores que no se pueden modificar por el usuario
        'id', 
        'created_at',
        'updated_at'
    ];

    protected $casts = [  //El modelo convertira el tipo de dato introducido al indicado aqui
        'deadline' => 'date',
        'done' => 'boolean'
    ];

    protected $hidden = [  //Valores que no queremos mostrar como por ejemplo al compartir una api
        'id', 
        'password'
    ];
}
