<?php

namespace App\Http\Controllers;

use App\Http\Filters\BaseQueryFilter;
use App\Http\Requests\Loans\GetLoanFormRequest;
use App\Models\Loan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class LoanController extends Controller
{
    public function getAll(GetLoanFormRequest $request): JsonResponse {
        $filters = $request->validated();

        $loanQueryFilter = new BaseQueryFilter(Loan::query(), 20);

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
