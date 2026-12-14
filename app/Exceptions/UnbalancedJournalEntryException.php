<?php

namespace App\Exceptions;

use Exception;

class UnbalancedJournalEntryException extends Exception
{
    public function __construct(float|string $debitSum, float|string $creditSum)
    {
        $message = sprintf(
            "Unbalanced Journal Entry Rejected! Total Debit (%s) does not equal Total Credit (%s). Double-entry bookkeeping rule requires Total Debit == Total Credit.",
            number_format((float)$debitSum, 2),
            number_format((float)$creditSum, 2)
        );
        parent::__construct($message, 422);
    }
}
