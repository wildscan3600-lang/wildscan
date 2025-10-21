const readerback = document.querySelector('.readerback');

if(readerback){
    let bac_gro_Red = [];

    const url = new URL(window.location.href);
    const titre = url.pathname.split('/').pop();

    fetch(`/api/mangas/${titre}`)
    .then(response => response.json())
    .then(data => {
        bac_gro_Red = data,
        console.log(data);
        
        readerback.style.background = `linear-gradient(rgba(0, 0, 0, 0.56), rgba(0, 0, 0, 0.32)),url(${bac_gro_Red.cover})`;
    })
    .catch(error => console.error(error));
}