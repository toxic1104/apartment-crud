<?php

namespace App\Http\Controllers;

use App\Models\Flats;
use Illuminate\Http\Request;

class FlatsController extends Controller
{
    public function dashboard(){
        return view('flats.dashboard');
    }

    public function add(){
        return view("flats.add");
    }
    public function save(Request $request){
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'mobile' => 'required',
            'email'=> 'required',
            'hobbies' => 'required',
            'place' => 'required',
            'food' => 'required'
        ]);
            // $data = $request->all();

            // // ✅ FIX HOBBIES ARRAY → STRING
            // if(isset($request->hobbies)){
            //     $data['hobbies'] = implode(",", $request->hobbies);
            // }

        $hobbies = implode(',',$request->hobbies ?? []);
        Flats::create([
            'name' => $request->name,
            'address' => $request->address,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'hobbies' =>$hobbies,
            'place' => $request->place,
            'food' => $request->food
        ]);
        return redirect('/view');
    }
    public function view(){
        $flats = Flats::all();
        return view('flats.view',compact('flats'));
    }
    public function edit($id)
    {
        $flat = Flats::find($id);
        return view('flats.edit', compact('flat'));
    }
    
    public function update(Request $request, $id)
    {
        $flat = Flats::find($id);

        $hobbies = implode(',', $request->hobbies ?? []);

        $flat->update([
            'name' => $request->name,
            'address' => $request->address,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'hobbies' => $hobbies,
            'place' => $request->place,
            'food' => $request->food
        ]);

        return redirect('/view');
    }

    public function delete($id){
        $flat = Flats::find($id);
        $flat->delete();
        return redirect('view');
    }




    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Flats $flats)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Flats $flats)
    {
        //
    }
}
