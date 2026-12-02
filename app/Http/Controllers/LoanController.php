<?php

namespace App\Http\Controllers;

use App\Http\Requests\Loans\LoanFormRequest;
use App\Services\LoanService;
use Illuminate\Http\JsonResponse;

class LoanController extends Controller
{
    public function __construct(
        private LoanService $loanService
    ) {}

    public function checkOut(LoanFormRequest $request): JsonResponse {
        $loan = $this->loanService->checkOut(
            $request->user_id,
            $request->book_id
        );

        return response()->json($loan);
    }

    public function checkIn(LoanFormRequest $request) {
        $loan = $this->loanService->checkIn(
            $request->user_id,
            $request->book_id
        );

        return response()->json($loan);
    }
}
