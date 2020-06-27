

// Vérifie si la page a été scroll au top
// affiche ou non la flèche up en conséquence
const pageUp = document.querySelector('.page_up');
window.addEventListener("scroll", function(){
  if(window.scrollY === 0){
      //user is at the top of the page; no need to show the back to top button
      pageUp.style.display = "none";
  } else {
      pageUp.style.display = "block";
  }
});