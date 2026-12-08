<?php

namespace App\Http\Controllers;

use App\Http\Requests\Loans\LoanFormRequest;
use App\Services\LoanService;
use Illuminate\Http\JsonResponse;
use App\Http\Filters\BaseQueryFilter;
use App\Http\Requests\Loans\GetLoanFormRequest;
use App\Models\Loan;
use Illuminate\Http\Response;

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

    public function checkIn(LoanFormRequest $request): JsonResponse {
        $loan = $this->loanService->checkIn(
            $request->user_id,
            $request->book_id
        );

        return response()->json($loan);
    }
        
    public function getAll(GetLoanFormRequest $request): JsonResponse {
        $filters = $request->validated();
        $queryBuilder = $request->user()->role === 'admin'
            ? Loan::query()
            : $request->user()->loans()->getQuery();
    
        $loanQueryFilter = new BaseQueryFilter($queryBuilder, 20);
    
        $loans = $loanQueryFilter->apply($filters)->get();
    
        return response()->json($loans, Response::HTTP_OK);
    }
    
    public function get(int $id): JsonResponse {
        $loan = Loan::find($id);
    
        if (! $loan) {
            return response()->json('', 404);
        }
    
        return response()->json($loan);
    }
}
