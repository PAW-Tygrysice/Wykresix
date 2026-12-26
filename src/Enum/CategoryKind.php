<?php

namespace App\Enum;

enum CategoryKind: string
{
    case Income = 'income';
    case Expense = 'expense';
    case Saving = 'saving';
}
