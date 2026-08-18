<?php

namespace App\Http\Controllers;

use App\Models\Recipient;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RecipientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $data = Recipient::sortable()->orderBy('name')->paginate(100);

        return view('admin.recipients.index', compact('data'));
    }

    /**
     * Display the specified resource.
     *
     * @param Recipient $recipient
     * @return Response
     */
    public function show(Recipient $recipient)
    {
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Recipient $recipient
     * @return Response
     */
    public function edit(Recipient $recipient)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param Recipient $recipient
     * @return Response
     */
    public function update(Request $request, Recipient $recipient)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Recipient $recipient
     * @return Response
     */
    public function destroy(Recipient $recipient)
    {
        //
    }

    public function toggle(Request $request, Recipient $recipient)
    {
        if($request->isXmlHttpRequest()) {
            $attribute  = $request->post('attribute');
            $value      = (bool) $request->post('value');
            $recipient->update([$attribute => $value]);
            $recipient->refresh();
            return response()->json($recipient);
        }

        return response()->json(['error' => 'no ajax request']);
    }

}
