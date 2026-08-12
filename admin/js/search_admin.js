var input_search = document.getElementById("input-search");
var icon_search = document.querySelector(".search-icon");
var key = input_search;
var searchable_pages = ["khachhang.php", "sanpham.php", "hoadon.php", "magiamgia.php"];

icon_search.onclick = search;
key.onkeydown = function(event) {
    if (event.keyCode === 13) {
        search();
    }
}

function search() {
    var page = window.location.pathname.split("/").pop();
    if (key.value != "" && searchable_pages.indexOf(page) !== -1) {
        window.location.href = page + "?key=" + encodeURIComponent(key.value);
    }
}
