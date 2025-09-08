function cancelCreate(e) {
    e.preventDefault();
    $(location).attr("href",route('circonstanceDiagnostics.index', 0));
}
