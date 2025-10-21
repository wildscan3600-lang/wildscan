@extends('zone-X.z-skeleton')

@section('title', 'PrePages')


@section('content')
    <div class="zx_pre">
    <h1>
        Biencenue sur la  page  #13263 , Mon maître  
    </h1>
    </div>

    <div class="form_body">
         <form  class="zx_main" method="POST" action="{{ route('zInserPres') }}">
        @csrf
        
        <div class="zx_mai_title">
            <h2>Veillez saisir le titre</h2>
            <textarea type="text" name="titre" placeholder="Legend of Daros" required minlength= "4"></textarea>
       
        </div>

        <div class="zx_mai_desc">
            <h2>La description</h2>
            <textarea name="synopsis" placeholder="Ecrire Ici.........." required></textarea>
        </div>

        <div class="zx_mai_cover">
            <h2>Lien de la page de couverture</h2>
            <input type="text" placeholder="Entrez le lien direct" name="cover" required id="imgcover">
            
        </div>


        @if(isset($message))
            <div>
            <h1>
                {{ $message }}
            </h1>
        </div>
        @endif




        <div class="zx_sub">
            <input type="submit" name="zx_vailde">
        </div>
    </form >

    </div>

        <div class="zx_img">
            
        </div>




<script>
document.addEventListener("DOMContentLoaded", function () {
    const imgcover = document.getElementById('imgcover');
    const zx_img = document.querySelector('.zx_img');

    imgcover.addEventListener('input', function () {
        const url = imgcover.value.trim();
        zx_img.innerHTML = url ? `<img src="${url}" alt="cover">` : '';
    });
});
</script>

@endsections