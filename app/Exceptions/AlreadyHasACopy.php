<?php

namespace App\Exceptions;

use RuntimeException;

class AlreadyHasACopy extends RuntimeException {
    public function __construct(int $userId, int $bookId) {
        parent::__construct("User $userId already has a copy of book $bookId");
    }
}