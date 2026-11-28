<?php
// معيار PSR-4: اسم الكلاس هو اسم الملف بالظبط
// App\Models\User  =>  src/Models/User.php

namespace App\Models;

class User
{
    public function __construct(public string $name) {}
}
