const ja_res_men = document.getElementById("hd_res_men");

if(ja_res_men){
    const ja_lin_men = document.getElementById("hd_lin_men");

ja_res_men.addEventListener("click", ()=>{
    ja_lin_men.classList.toggle('vis');
})
}

/*LoupeForm*/

    const input = document.getElementById('inputLoupe');
    if (input){

    const WrCar = document.querySelector('.lou_wr_car');
    const opWralog = document.querySelector('.hd_lou_res');

    input.addEventListener('input', ()=>{
            let content = input.value;

            if(content ===''){
                WrCar.innerHTML = '<li><p>Aucun résultat trouvé.</p></li>';
                    return;
            }

            console.log(content);

            const f = new FormData();
            f.append('barInput', content);

            fetch("/api/search",{
                method:'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body:f

            })
            .then(res => res.json())

            .then(data => {

                WrCar.innerHTML ="";

                if (data.length === 0) {
                    WrCar.innerHTML = '<li><p>Aucun résultat trouvé.</p></li>';
                    return;
                }

                    WrCar.innerHTML = data.map(item =>`
                    <li>
                        <a href="/mangas/${item.titre}">
                            <img src="${item.cover}" alt="">
                            <p> ${item.titre} </p>
                        </a>
                    </li>

                `).join('');
                
            })


            .catch(error => console.error(error));


            })


    input.addEventListener("click", ()=>{
        opWralog.classList.toggle('vis');
    })

    document.querySelector('main').addEventListener('click', ()=>{
        opWralog.classList.remove('vis');
    })

    }
