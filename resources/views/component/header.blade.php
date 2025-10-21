<meta name="csrf-token" content="{{ csrf_token() }}">


<header>
    <ul class="hd_log">
        <li>
            <a href=" {{ route('home') }} ">
              <img src="https://i.imgur.com/29VMeX1.png" alt="Logo" id="hd_log_max" referrerpolicy="no-referrer">
                <img src="https://i.imgur.com/1P21diW.png" alt="" id="hd_log_min" referrerpolicy="no-referrer">
            </a>
        </li>
    </ul>

     <div class="hd_res_men" id="hd_res_men">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
    </div>

    <div class="hd_lin_men" id="hd_lin_men">
        <ul >

        <li>
            <a href="">Découvertes</a>
        </li>

        <li>
            <a href="">Nouveautés</a>
        </li>

        <li>
            <a href="">A propos</a>
        </li>

            <li>
            <a href="">Contact</a>
        </li>

        </ul>
    </div>

        <div class="hd_lou_rec">
            <img src="https://i.imgur.com/0nVVJiy.png" alt="" id="imgLoupe" referrerpolicy="no-referrer"> 

                <form  id="LoupeForm" method="GET"> 
                    <input type="search" id="inputLoupe" placeholder="Recherche" name="barInput"  >
                </form> 
        </div>

        <div class="hd_lou_res">
                <ul class="lou_wr_car">
                   
               
                </ul>
        </div>


        <div class="hd_con_acm">    

            <a href="" >
                <img src="https://i.imgur.com/RvfgqYE.png" alt="" referrerpolicy="no-referrer">
            </a>

        </div>
</header>


