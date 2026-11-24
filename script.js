function toggleArtists(user_id) {
    var element = document.getElementById("favoriteArtists-" + user_id);
    if (element.style.display === "none") {
        element.style.display = "block";
    } else {
        element.style.display = "none";
    }
}