<?php

namespace App\Exceptions;

use RuntimeException;

class NoCopiesAvailable extends RuntimeException {
    public function __construct() {
        parent::__construct('No copies available');
    }
}