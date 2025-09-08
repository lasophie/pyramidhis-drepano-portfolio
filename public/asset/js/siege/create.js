function cancelCreate(e) {
    e.preventDefault();
    $(location).attr("href",route('sieges.index', 0));
}
