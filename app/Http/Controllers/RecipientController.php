<?php

namespace App\Http\Controllers;

use App\Models\Recipient;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Requests\StoreRecipientRequest;
use App\Http\Requests\UpdateRecipientRequest;

class RecipientController extends Controller
{
    protected $routePrefix = 'recipients';
    protected $viewPrefix = 'admin.recipients';

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $data = Recipient::sortable()->orderBy('name')->paginate(100);

        return view($this->viewPrefix . '.' . __FUNCTION__, compact('data'));
    }

    public function create()
    {
        return view($this->viewPrefix . '.' . __FUNCTION__);
    }


    /**
     * Store the specified resource in storage.
     *
     * @param Request $request
     * @param Recipient $recipient
     * @return Response
     */
    public function store(StoreRecipientRequest $request, Recipient $recipient)
    {
        try {
            $recipient = Recipient::create($request->validated());
            return redirect()->route($this->routePrefix . '.index')->with('success', 'Daten erfolgreich angelegt!');
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param Recipient $recipient
     * @return Response
     */
    public function edit(Recipient $recipient)
    {
        return view($this->viewPrefix . '.' . __FUNCTION__, compact('recipient'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param Recipient $recipient
     * @return Response
     */
    public function update(UpdateRecipientRequest $request, Recipient $recipient)
    {
        try {
            $recipient->update($request->validated());
            return redirect()->route($this->routePrefix . '.index')->with('success', 'Daten erfolgreich bearbeitet!');
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Recipient $recipient
     * @return Response
     */
    public function destroy(Recipient $recipient)
    {
        try {
            $recipient->delete();
            return back()->with('success', 'Daten erfolgreich gelöscht!');
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        }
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
