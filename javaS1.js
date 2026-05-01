function func1(){
    const a = document.getElementById("search").value.toLowerCase().trim();
    const links = {
        "onepiece": "https://animesuge.com.in/one-piece-episode-1155/",
        "demon slayer": "https://animesuge.com.in/demon-slayer-kimetsu-no-yaiba-swordsmith-village-arc-episode-1/",
        "bleach": "https://animesuge.com.in/bleach-the-movie-the-diamonddust-rebellion-episode-1/",
        "solo leveling": "https://animesuge.com.in/solo-leveling-episode-1/",
        "naruto": "https://animesuge.com.in/naruto-shippuuden-episode-1/",
        "jujutsu kaisen": "https://animesuge.com.in/jujutsu-kaisen-the-culling-game-part-1-episode-1/"
    };

    if (links[a]) {
        window.location.href = links[a];
    } else {
        alert("Anime not found!");
    }
}
function func2(){
	window.location.href="file:///home/nav/Desktop/Information.html";
}
