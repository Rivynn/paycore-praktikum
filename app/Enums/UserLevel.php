<?php

namespace App\Enums;

enum UserLevel: string
{
    case ADMIN = "admin";
    case EMPLOYEE = "employee";

    public function label(): string
    {
        return match($this) {
            self::ADMIN => "Administrator",
            self::EMPLOYEE => "Employee"
        };
    }
}
