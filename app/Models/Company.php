<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Company extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    

// namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;

// class Company extends Model
// {
    use HasFactory;

    protected $fillable = ['name','email','logo','website','password'];

    protected $hidden = ['password'];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function company()
{
    return $this->belongsTo(Company::class);
}

}




