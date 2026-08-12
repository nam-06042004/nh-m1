/**
 * Sends an url-encoded POST request.
 * params is an object of field names and values, onSuccess receives the response text.
 */
function postForm(url, params, onSuccess, async) {
    var xhttp = new XMLHttpRequest();
    if (onSuccess) {
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                onSuccess(this.responseText);
            }
        };
    }
    xhttp.open("POST", url, async === undefined ? true : async);
    xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhttp.send(new URLSearchParams(params).toString());
}
