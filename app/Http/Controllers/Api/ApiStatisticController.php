<?php
namespace App\Http\Controllers\Api;

use App\Models\Konto;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Resources\KontoResource;
use App\Http\Resources\KontoShortResource;

class ApiStatisticController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $data = QueryBuilder::for(Konto::class)
            ->allowedFilters(['buchungstag', 'buchungstext', 'wer', 'betrag'])
            ->get();

        $data = KontoShortResource::collection($data);

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param Konto $konto
     * @return Response
     */
    public function show(Konto $konto)
    {
        $data = new KontoResource($konto);
        return response()->json($data);
    }
}
