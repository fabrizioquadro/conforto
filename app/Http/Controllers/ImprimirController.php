<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ImprimirController extends Controller
{
    public function imprimir(Request $request){
        $dados = $request->dados;

        echo '
        <!doctype html>
        <html lang="en">
            <head>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <title>Imprimir</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
                <style>
                @media print {
                    th,td, label, b {
                        font-size: 10px !important;
                    }
                    * {
                        padding: 3px !important;
                    }
                }
                </style>
            </head>
            <body>
                <div class="container">
                    <div class="row">
                        <div class="col-3">
                            <img src="/public/img/logo.jpeg" class="img-fluid">
                        </div>
                    </div>
                    '.$dados.'
                </div>
            </body>
            <script>
                window.addEventListener("load", ()=>{
                    print();
                })

                window.addEventListener("afterprint", ()=>{
                    window.close();
                })
            </script>
        </html>
        ';
    }
}
