document.getElementById('form').addEventListener('submit', function(e) {
    const addres_from = document.getElementById('address_from').value.toLowerCase();
    const addres_to = document.getElementById('address_to').value.toLowerCase();
    const addressErr = document.getElementById('addressErr');

    if(addres_from && addres_to && addres_to === addres_from) {
        e.preventDefault();
        addressErr.classList.remove('d-none');
    } else {
        addressErr.classList.add('d-none');
    }
})