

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


// Editeur de texte
tinymce.init({
  selector: 'textarea',
  plugins : "link,image,preview,save,lists,autolink,contextmenu,searchreplace,hr",
  
  menubar: false,
toolbar: 'cancel undo redo | cut copy paste searchreplace | bold italic underline strikethrough sub sup | hr blockquote removeformat | alignleft aligncenter alignright alignjustify | bullist numlist | outdent indent | link image | preview',
  //fixed_toolbar_container: '#mytoolbar',
  //inline: true

  branding: false,
  elementpath: false,
  resize: false,
  height : 300,
 
// alternative config for mobile
mobile: { 
theme: 'mobile',
plugins: [ 'autosave', 'lists', 'autolink' ],
toolbar: [ 'undo', 'bold', 'italic', 'styleselect' ]
}
});