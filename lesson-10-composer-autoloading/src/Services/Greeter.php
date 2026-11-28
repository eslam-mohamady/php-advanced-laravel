<?php
// فاصل namespace يتحول لفاصل فولدرات

namespace App\Services;

use App\Models\User;

class Greeter
{
    public function greet(User $user): string
    {
        return "أهلاً يا {$user->name}";
    }
}
