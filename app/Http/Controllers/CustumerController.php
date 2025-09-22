<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Custumer;

class CustumerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $custumer = custumer::all();
        return view('custumer.index', compact('custumer'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('custumer.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
        'name'=> 'required|string|max:255|',
        'phone' => 'required|string',
        'address'=>'required|string',

       ]);

       Custumer::create([
        'name' =>$request->name,
        'phone' => $request->phone,
        'address'=> $request->address
       ]);

        return redirect()->route('custumer.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $dataeditcustumer = custumer::find($id);
        return view('custumer.edit', compact('dataeditcustumer'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
         $request->validate([
        'name'=> 'required|string|max:255|',
        'phone' => 'required|string',
        'address'=>'required|string',
        ]);

        $updatedata = custumer::findOrFail($id);
        $updatedata ->update([
        'name' =>$request->name,
        'phone' => $request->phone,
        'address'=> $request->address
        ]);

         return redirect()->route('custumer.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        custumer::where('custumer_id', $id)->delete();
        return redirect()->route('custumer.index');
    }
}
