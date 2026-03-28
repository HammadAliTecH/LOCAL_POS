document.addEventListener('DOMContentLoaded' , function(){

var cat_button = document.getElementById('category_bu');
var prod_button = document.getElementById('product_bu');

document.getElementById('category_section').classList.add('d-none');
document.getElementById('prod_section').classList.add('d-none');

//FOR COLORING
function fade_style(element)
{
  element.style.backgroundColor = 'transparent';
  element.style.borderLeft = 'none';
  element.style.color = 'white';
  element.style.fontWeight = 'normal';
}
//FOR FADING
function set_style(element)
{
  element.style.backgroundColor = 'rgba(255, 165, 0, 0.1)';
  element.style.borderLeft = '5px solid orange';
  element.style.color = 'orange';
  element.style.fontWeight = 'bold';
}




cat_button.addEventListener('click',function(){
set_style(cat_button);
fade_style(prod_button);
document.getElementById('category_section').classList.remove('d-none');
document.getElementById('prod_section').classList.add('d-none');

});


prod_button.addEventListener('click',function(){
set_style(prod_button);
fade_style(cat_button);
document.getElementById('category_section').classList.add('d-none');
document.getElementById('prod_section').classList.remove('d-none');

});



});