<?php

namespace App\Exceptions;

use RuntimeException;

class NoLoan extends RuntimeException {
    public function __construct(int $userId, int $bookId) {
        parent::__construct("User $userId has no loan for book $bookId");
    }
}