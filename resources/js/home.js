
document.addEventListener('DOMContentLoaded', () => {


    const back = document.getElementById('background');
    const items = document.querySelectorAll('.main_car_item');
    const btnNext = document.getElementById('main_btn_next');
    const btnPrev = document.getElementById('main_btn_prev');
    const dots = document.querySelectorAll('.dots');
    let tab_scan = [];
    let index = 0;
    let action = [];


    if(back){

    // Fonction pour mettre à jour l'affichage
    function move() {
        items.forEach(item => item.classList.remove('vis'));
        items[index].classList.add('vis');

        dots.forEach(dot => dot.classList.remove('active'));
        dots[index].classList.add('active');

        // Met à jour le fond si les données sont prêtes
        if (tab_scan.length > 0 && tab_scan[index]) {
            const theme = tab_scan[index].cover;
            back.style.background = ` linear-gradient(rgba(0, 0, 0, 0.56), rgba(0, 0, 0, 0.32)),url(${theme})`;
        }
    }

    // Bouton suivant
    btnNext.addEventListener('click', () => {
        index = (index + 1) % items.length;
        move();
    });

    // Bouton précédent
    btnPrev.addEventListener('click', () => {
        index = (index - 1 + items.length) % items.length;
        move();
    });

    // Récupération des données
    fetch('/api/test')
        .then(response => response.json())
        .then(data => {
            tab_scan = data.main;
            action = data.action;
            console.log('Montre moi le ', action);
            move(); // initialise le fond avec le premier scan
        });
    
    
    }else{
        console.log('Aron est beau');
    }




});

