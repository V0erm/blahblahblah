setTimeout(() => {

    const imagesUrl = [
        "https://oyster.ignimgs.com/wordpress/stg.ign.com/2012/12/AC3.jpg",
        "https://i.redd.it/whats-the-best-video-game-cover-of-all-time-v0-kbnbeuty483d1.jpg?width=1000&format=pjpg&auto=webp&s=fea813ee01b1f5cc1ba1bdc0e48f602ac8047653",
        "https://cdn.mos.cms.futurecdn.net/XoDngjtvAm8oYyNjkZDHwV.jpg",
        "https://upload.wikimedia.org/wikipedia/en/thumb/f/f9/Portal2cover.jpg/250px-Portal2cover.jpg"
    ];

    const parent = document.getElementById("login-animation");
    const images = [];
    const fragment = document.createDocumentFragment();

    // Create images
    imagesUrl.forEach(url => {
        const img = document.createElement("img");
        img.src = url;
        fragment.appendChild(img);
        images.push(img);
    });

    parent.appendChild(fragment);

    function animateImages() {
        images.forEach((img, index) => {
            setTimeout(() => {
                img.classList.add("fade-in");
            }, index * 1000);
        });
    }

    animateImages();

}, 5000);
