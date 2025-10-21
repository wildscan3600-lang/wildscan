@extends('component.skeleton')

@section('title')
{{ $scan->titre }}
@endsection

@section('content')
    <div class="readerback" ></div>

    <section class="mg_part_self_con">
        <nav class="mg_main_desc">

                <div class="main_dsc_i">
                    <img src=" {{ $scan->cover }} " alt="">
                </div>
                <div class="main_desc_t">
                    <h1>
                        {{ $scan->titre }}
                    </h1>

                    <p>
                      {{ $scan->synopsis }}
                    </p>

                    <div class="main_desc_b">
                        <button>
                            Lire le premier
                        </button>
                        <button>
                            Lire le dernier
                        </button>
                    </div>
                </div>
        </nav>

        <nav class="mg_main_chap">
            <div class="main_chap_par_u">

            </div>
            <div class="main_chap_par_d">
                <div class="chap_par_d_tit">
                    <h1>Liste des chapitres</h1>
                </div>
                <ul class="chap_obj_prin">
                    <li>
                        <a href="">
                             <img src="{{ $scan->cover }}" alt="">
                            Chapitre 23
                        </a>
                    </li>

                

                </ul>
            </div>
        </nav>
    </section>


@endsection