<?php

namespace App\Enums;

enum OtpPurpose: string
{
    case Register = 'register';
    case ResetPassword = 'reset_password';
}
