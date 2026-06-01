if(window.location.search.includes('success')) {
    new bootstrap.Toast(document.getElementById('toast')).show();
    history.replaceState(null, '', location.pathname);
}