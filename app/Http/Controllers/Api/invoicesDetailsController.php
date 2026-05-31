<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class invoicesDetailsController extends Controller
{
   
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        //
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
        //
    }

  
    public function destroy($id)
    {
        //
    }
    public function open_file($invoice_number, $file_name)
    {
    $filePath = $invoice_number . '/' . $file_name;

    if (!Storage::disk('Attachments')->exists($filePath)) {
        return response()->json(['message' => 'File not found'], 404);
    }

    $file = Storage::disk('Attachments')->get($filePath);
    $type = Storage::disk('Attachments')->mimeType($filePath);

    return response($file, 200)->header('Content-Type', $type);
}

public function download($invoice_number, $file_name)
{
    $filePath = $invoice_number . '/' . $file_name;

    $disk = Storage::disk('Attachments');

    if (!$disk->exists($filePath)) {
        return response()->json([
            'message' => 'File not Found'
        ], 404);
    }

    return response()->download(
        $disk->path($filePath),
        $file_name,
        [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$file_name.'"',
        ]
    );
}
}
