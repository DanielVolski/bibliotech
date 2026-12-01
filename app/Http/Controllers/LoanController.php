<?php

namespace App\Http\Controllers;

use App\Exceptions\AlreadyHasACopy;
use App\Exceptions\NoCopiesAvailable;
use App\Http\Requests\Loans\LoanFormRequest;
use App\Models\Book;
use App\Models\Loan;

class LoanController extends Controller
{
    public function loan(LoanFormRequest $request) {
        if (! $this->isACopyAvailable($request->book_id)) {
            throw new NoCopiesAvailable();
        }

        if ($this->alreadyHasACopy($request->user_id, $request->book_id)) {
            throw new AlreadyHasACopy($request->user_id, $request->book_id);
        }
    }

    private function isACopyAvailable(int $bookId) {
        $query = Book::query();

        return $query->where('id', '=', $bookId)
            ->where('available_quantity', '>=', 1)
            ->exists();
    }

    private function alreadyHasACopy(int $userId, int $bookId) {
        $query = Loan::query();

        return $query->where('user_id', '=', $userId)
            ->where('book_id', '=', $bookId)
            ->whereNull('return_date')
            ->exists();
    }
}
