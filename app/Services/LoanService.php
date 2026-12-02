<?php

namespace App\Services;

use App\Exceptions\AlreadyHasACopy;
use App\Exceptions\NoCopiesAvailable;
use App\Exceptions\NoLoan;
use App\Models\Book;
use App\Models\Loan;
use Carbon\Carbon;

class LoanService {
    public function checkOut(int $userId, int $bookId): Loan {
        if (! $this->isACopyAvailable($bookId)) {
            throw new NoCopiesAvailable();
        }

        if ($this->alreadyHasACopy($userId, $bookId)) {
            throw new AlreadyHasACopy($userId, $bookId);
        }

        return $this->makeLoan($userId, $bookId);
    }

    public function checkIn(int $userId, int $bookId): Loan {
        $loan = $this->getUserLoan($userId, $bookId);

        if (! $loan) {
            throw new NoLoan($userId, $bookId);
        }

        return $this->returnLoan($loan);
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

    private function makeLoan(int $userId, int $bookId): Loan {
        $checkoutDate = Carbon::today(); 

        $loan = Loan::create([
            'book_id' => $bookId,
            'user_id' => $userId,
            'checkout_date' => $checkoutDate,
            'due_date' => $checkoutDate->copy()->addDays(14),    
            'status' => 'active'
        ]);

        Book::where('id', '=', $bookId)->decrement('available_quantity');

        return $loan;
    }

    private function getUserLoan(int $userId, int $bookId): ?Loan {
        return Loan::where('user_id', '=', $userId)
            ->where('book_id', '=', $bookId)
            ->where('status', '=', 'active')
            ->first();
    }

    private function returnLoan(Loan $loan): Loan {
        Book::where('id', '=', $loan->bookId)->increment('available_quantity');

        $loan->update([
            'status' => 'returned',
            'return_date' => Carbon::today(),
        ]);

        return $loan; 
    }
}