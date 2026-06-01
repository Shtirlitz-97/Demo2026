function changeStatus(orderId) {
    const select = document.getElementById('select-'+orderId);
    const reject = document.getElementById('reject-'+orderId);

    if(select.value == '4') {
        reject.classList.remove('d-none');
        reject.required = true;
    } else {
        reject.classList.add('d-none');
        reject.required = false;
    }
}