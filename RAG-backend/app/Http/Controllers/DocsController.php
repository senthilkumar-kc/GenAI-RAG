<?php
namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DocsController extends Controller
{
    public function store(Request $req)
    {
        Document::Create(
            [
                'text' => $req->text,
                'embedding' => $req->embedding,
                'source_url' => $req->source_url
            ]
        );

        return response()->json(['status' => 'stored']);
    }

    public function index()
    {
        return Document::select('id','text','embedding','source_url')->get();
    }

    public function storeMany(Request $request){
        $data = $request->validate([
            'doc_id' => 'required|string',
            'chunks' => 'required|array'
        ]);

        $rows = [];
        foreach ($data['chunks'] as $c) {
            $chunk_data = json_decode($c);
            foreach($chunk_data as $chk_key => $chk_val){
                if($chk_key == 'doc_id'){
                    $doc_id = $chk_val;
                    continue;
                }
                foreach($chk_val as $data_key => $data_val){
                    $rows[] = [
                        'doc_id' => $doc_id,
                        'chunk_index' => $data_val->chunk_index,
                        'page_numbers' => $data_val->page_numbers ?? null,
                        'text' => $data_val->text,
                        'embedding' => json_encode($data_val->embedding),
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];
                }
            }
        }

        \DB::table('document_chunks')->insert($rows);
        return response()->json(['inserted' => count($rows)], 201);
    }

    public function fetchChunk(){
        return \DB::table('document_chunks')->select('id','text','embedding')->get();
    }

}
