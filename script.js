function shop(){

window.location="products.php"

}

// function addCart(id){

// fetch("cart.php?id="+id)

// .then(res=>res.text())

// .then(data=>alert(data))

// }
function addCart(id){

fetch("cart.php?id="+id)

.then(response => response.text())

.then(data => {

alert(data);

})

}

function filter(type){

let cards=document.querySelectorAll(".card")

cards.forEach(card=>{

if(type=="all" || card.innerText.includes(type))

card.style.display="block"

else

card.style.display="none"

})

}


function changeImage(el){
    el.closest('.card').querySelector('.main-img').src = el.src;
}

let slides = document.querySelectorAll(".slide");
let index = 0;

function showSlide() {
    slides.forEach(slide => slide.classList.remove("active"));
    slides[index].classList.add("active");

    index++;
    if(index >= slides.length){
        index = 0;
    }
}

// change every 3 seconds
setInterval(showSlide, 3000);
