<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products=product::all();
        return view('product.index',compact('products'));

     /*  $select = product::select('select * from products');
        return view ('product.index')->with('name',$select);*/
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('product.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate(
            [
                'name'=>'required',
                'email'=>'required',
                'detail'=>'required'

            ]
            );
        $product=product::create($request->all());
        return redirect()->route('product.index')->with('success','added sucssefully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\product  $product
     * @return \Illuminate\Http\Response
     */
    public function show(product $product)
    {
        return view('product.show',compact('product'));
    }


    public function edit(product $product)
    {
        return view('product.edit',compact('product'));
    }


    public function update(Request $request, product $product)
    {
        $request->validate(
            [
                'name'=>'required',
                'email'=>'required',

            ]
            );
        $product->update($request->all());
        return redirect()->route('product.index')->with('success','updated sucssefully');
    }


    public function destroy(product $product)
    {
        $product->delete();
        return redirect()->route('product.index')->with('success','deletes sucssefully');
    }
    public function softDelete($id)
    {
        $product=product::find($id)->delete();

        return redirect()->route('product.index')->with('success','deletes sucssefully');
    }
}
