/**
 * Wires the +/- icons surrounding every quantity input on the page.
 * onChange, when given, is called with the input after its value changed.
 */
function bindQuantityControls(onChange) {
    document.querySelectorAll('.fa-plus').forEach(function(item) {
        item.onclick = function() {
            stepQuantity(item.previousElementSibling, 1, onChange);
        }
    })

    document.querySelectorAll('.fa-minus').forEach(function(item) {
        item.onclick = function() {
            stepQuantity(item.nextElementSibling, -1, onChange);
        }
    })
}

function stepQuantity(input, step, onChange) {
    let quantity = parseInt(input.value);
    let max = parseInt(input.max);
    if ((step > 0 && quantity >= max) || (step < 0 && quantity <= 1)) {
        return;
    }
    input.value = quantity + step;
    if (onChange) {
        onChange(input);
    }
}
