var dong=document.querySelectorAll(".text2");
var header=document.querySelector('.heder-cthd');
var table = document.querySelector('.table-3');
dong.forEach((item,index)=>{
  item.addEventListener("click",function(){
    id=item.getAttribute('id_order');
    lay_id(id);
    var selectedRow = document.querySelector(".selected");
    if (selectedRow != null) {
        selectedRow.classList.remove("selected");
    }
    item.classList.add("selected");
  })
})
function lay_id(id){
    postForm("./bang_hoadon.php", { prod_id: id }, function(response) {
        header.innerHTML = response;
    });
}
