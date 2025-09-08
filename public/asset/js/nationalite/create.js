function cancelCreate(e) {
    e.preventDefault();
    $(location).attr("href",route('nationalites.index', 0));
}
