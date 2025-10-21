@extends('component.skeleton')

@section('title', 'Home')

@section('content')
  <section class="cnt_main">
        <div class="background" id="background">
            
        </div>

           <button id="main_btn_prev">
               <
            </button>
        
        <ul class="cnt_main_car">
         
            @foreach ( $tab_scans as $scan )
            
            <li class="main_car_item">
                <a href="{{ route('reader',$scan->titre)}}">
                    <div class="car_item_cov">
                        <img src=" {{ $scan->cover}} " alt="">
                    </div>

                    <div class="car_item_tit">
                        <h3>
                            {{ $scan->titre }}
                        </h3>

                        <p>
                            {{ $scan->synopsis }}    
                    </p>
                    </div>
                    
                </a>
            </li>
             @endforeach

            
        </ul>

         <button id="main_btn_next">
            >
        </button>

        <div class="motherDots">
            <p class="dots"></p>
            <p class="dots"></p>
            <p class="dots"></p>
            <p class="dots"></p>
            <p class="dots"></p>
            <p class="dots"></p>
        </div>
    </section>

    <section class="cnt_sec">
        <div class="cnt_sec_title">
            <h1>
                Top Action
            </h1>
        </div>

        <ul class="cnt_sec_car">

          @foreach ($tab_action as $action )
          
            <li class="sec_car_item">
            <a href=" {{ route('reader',$action->titre) }} ">
                <img src=" {{ $action->cover }} " alt="">
                <h3>
                    {{ $action->titre }}
                </h3>
            </a>
          </li>

          @endforeach


        </ul >
    </section>


       <section class="cnt_sec">
        <div class="cnt_sec_title">
            <h1>
                Top Romance
            </h1>
        </div>

        <ul class="cnt_sec_car">

          @foreach ($tab_rom as $rom )
          
            <li class="sec_car_item">
            <a href=" {{ route('reader', $rom->titre) }} ">
                <img src=" {{ $rom->cover }} " alt="">
                <h3>
                    {{ $rom->titre }}
                </h3>
            </a>
          </li>

          @endforeach


        </ul >
    </section>


           <section class="cnt_sec">
        <div class="cnt_sec_title">
            <h1>
                Top Adult
            </h1>
        </div>

        <ul class="cnt_sec_car">

          @foreach ($tab_adt as $adt )
          
            <li class="sec_car_item">
            <a href=" {{ route('reader',$adt->titre) }} ">
                <img src=" {{ $adt->cover }} " alt="">
                <h3>
                    {{ $adt->titre }}
                </h3>
            </a>
          </li>

          @endforeach


        </ul >
    </section>


@endsection