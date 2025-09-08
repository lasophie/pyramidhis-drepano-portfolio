function cancelCreate(e) {
    e.preventDefault();
    $(location).attr("href",route('professions.index', 0));
}
