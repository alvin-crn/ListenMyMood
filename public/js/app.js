$(function () {
    const $buttonEmoji = $("#emoji-btn");
    const $picker = $("#emoji-picker");
    const $vinyl = $("#vinyl-logo");
    let angle = 0;
    let speed = 1;
    let animId = null;

    // Menu emoji ---
    $buttonEmoji.on("click", function (e) {
        e.stopPropagation();
        $picker.toggle();
    });

    $(document).on("click", function (e) {
        if (!$(e.target).closest("#emoji-btn, emoji-picker").length) {
            $picker.hide();
        }
    });

    $picker.on("emoji-click", function (event) {
        $(".main-container-track").hide();
        const emoji = event.originalEvent.detail.unicode;
        if (emoji) {
            $buttonEmoji.text(emoji);
            $picker.hide();
        }
    });
    // ---

    //Recherche d'une playlist avec un emoji ---
    $picker.on("emoji-click", function (event) {
        const emojiData = event.detail.emoji;
        const query = [emojiData.annotation, ...emojiData.tags].join(" ");
        const loader = $("#loader-playlist");
        const containerPlaylist = $(".list-playlist");

        loader.show();
        containerPlaylist.empty();

        $.ajax({
            url: "../search/playlist",
            method: "GET",
            data: { q: query },
            success: function (data) {
                console.log("Playlists trouvées pour", query, data);

                data.forEach(playlist => {
                    const descriptionText = playlist.description ? playlist.description : "Aucune description";

                    const image = playlist.images && playlist.images.length > 0 ? playlist.images[0].url : "/img/playlist-default-cover.png";

                    const playlistCard = `
                        <div class="playlist-card card" id="${playlist.id}">
                            <img src="${image}" alt="Playlist-cover">
                            <div class="body-card">
                                <div class="header-body-card">
                                    <p class="title-playlist">${playlist.name}</p>
                                    <p class="number-tracks">${playlist.tracks.total} titres</p>
                                </div>
                                <p class="link"><a href="${playlist.owner.external_urls.spotify}" class="owner" target="_blank">Par ${playlist.owner.display_name}</a></p>
                                <p class="description">${descriptionText}</p>
                            </div>
                            <input type="hidden" value="${playlist.external_urls.spotify}">
                        </div>
                    `;
                    containerPlaylist.append(playlistCard);
                });
            },
            error: function (xhr, status, error) {
                console.error("Erreur lors de la recherche :", error);
            },
            complete: function () {
                loader.hide();
            },
        });
    });
    // ---

    //Afficher les musiques d'une playlist ---
    $(".list-playlist").on("click", ".playlist-card", function () {
        const playlistId = $(this).attr("id");
        const playlistUrl = $(this).find("input[type='hidden']").val();
        const loader = $("#loader-tracks");

        $(".main-container-track").attr("style", "display:flex");
        loader.show();

        $.ajax({
            url: `../search/playlist/${playlistId}/tracks`,
            method: "GET",
            success: function (tracks) {
                console.log("Musiques récupérées :", tracks);

                const containerTracks = $(".list-track");
                containerTracks.empty();

                $(".open-playlist-btn").parent().attr("href", playlistUrl);

                if (!Array.isArray(tracks) || tracks.length === 0) {
                    containerTracks.append("<p>Aucune musique trouvée.</p>");
                    return;
                }

                tracks.forEach(track => {
                    const artists = Array.isArray(track.artists) ? track.artists.join(", ") : "Artiste inconnu";

                    const trackCard = `
                    <div class="track-card card" id="${track.id}">
                        <img src="${track.album?.image || '{{ asset("img/playlist-default-cover.png") }}'}" alt="track-cover">
                        <div class="body-card">
                            <div class="header-body-card">
                                <p class="title-track">${track.name}</p>
                                <p class="duration">${formatDuration(track.duration_ms)}</p>
                            </div>
                            <p class="link title-album">
                                <a href="${track.album?.url || "#"}" target="_blank">${track.album?.name || "Inconnu"}</a>
                            </p>
                            <p class="artists">
                                Par ${artists}
                            </p>
                        </div>
                    </div>
                    `;
                    containerTracks.append(trackCard);
                });
            },
            error: function (xhr, status, error) {
                console.error("Erreur :", error);
                loader.hide();
            },
            complete: function () {
                loader.hide();
            },
        });
    });
    // ---

    // Fonction utilitaire pour formater la durée en mm:ss ---
    function formatDuration(ms) {
        if (!ms) return "–";
        const minutes = Math.floor(ms / 60000);
        const seconds = Math.floor((ms % 60000) / 1000);
        return `${minutes}:${seconds < 10 ? "0" : ""}${seconds}`;
    }
    // ---

    // Changer vitesse de rotation du vinyl (hover)
    function rotate() {
        angle = (angle + speed) % 360;
        $vinyl.css("transform", `rotate(${angle}deg)`);
        animId = requestAnimationFrame(rotate);
    }

    rotate();

    $vinyl.on("mouseenter", () => {
        speed = 2;
    });

    $vinyl.on("mouseleave", () => {
        speed = 1;
    });
    // ---

    //console
    $("emoji-picker").on("emoji-click", function (event) {
        console.log(event.originalEvent.detail);
    });
});
